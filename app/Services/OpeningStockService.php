<?php

namespace App\Services;

use App\Models\Item;
use App\Models\OpeningStock;
use App\Models\StockBalance;
use App\Models\StockLayer;
use App\Models\StockLocation;
use App\Models\StockMovement;
use App\Models\Unit;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OpeningStockService
{
    public function __construct(private StockUnitConverter $converter) {}

    public function saveDraft(array $data, int $userId, ?OpeningStock $opening = null): OpeningStock
    {
        return DB::transaction(function () use ($data, $userId, $opening) {
            if ($opening) {
                $opening = OpeningStock::lockForUpdate()->findOrFail($opening->id);
                $this->requireDraft($opening);
            }
            [$units, $items, $locations] = $this->lockMasters($data['lines']);
            $lines = [];
            foreach ($data['lines'] as $line) $lines[] = $this->normalize($line, $units, $items, $locations);
            $header = collect($data)->only(['opening_date', 'reference', 'notes'])->all() + ['updated_by' => $userId];
            if (!$opening) {
                $opening = OpeningStock::create($header + ['submission_key' => $data['submission_key'], 'created_by' => $userId]);
                $opening->number = 'OB-'.str_pad((string) $opening->id, 6, '0', STR_PAD_LEFT);
                $opening->save();
            } else {
                $opening->update($header);
                $opening->lines()->delete();
            }
            $opening->lines()->createMany($lines);
            return $opening->refresh();
        });
    }

    public function post(OpeningStock $opening, int $userId): OpeningStock
    {
        return DB::transaction(function () use ($opening, $userId) {
            $opening = OpeningStock::lockForUpdate()->findOrFail($opening->id);
            if ($opening->status === 'posted') return $opening;
            $this->requireDraft($opening);
            $lines = $opening->lines()->orderBy('id')->get();
            if ($lines->isEmpty()) $this->fail('Add at least one opening stock line.');
            [$units, $items, $locations] = $this->lockMasters($lines->toArray());
            foreach ($lines as $line) {
                $current = $this->normalize($line->toArray(), $units, $items, $locations);
                if ($current['stock_unit_id'] !== (int) $line->stock_unit_id || $current['conversion_snapshot'] !== $line->conversion_snapshot) {
                    $this->fail('Unit definitions changed since this draft was saved. Edit and save the draft to review the new quantities before posting.');
                }
            }
            foreach ($lines->groupBy(fn($line) => $line->item_id.':'.$line->location_id) as $pairLines) {
                $first = $pairLines->first();
                if (DB::table('stock_opening_positions')->where('item_id', $first->item_id)->where('location_id', $first->location_id)->exists()) {
                    $this->fail("Opening stock already exists for {$first->item_code} at {$first->location_code}. Reverse the earlier opening before replacing it.");
                }
                DB::table('stock_opening_positions')->insert(['item_id' => $first->item_id, 'location_id' => $first->location_id, 'opening_stock_id' => $opening->id]);
                $balance = StockBalance::firstOrCreate(['item_id' => $first->item_id, 'location_id' => $first->location_id], ['unit_id' => $first->stock_unit_id, 'quantity' => 0, 'value' => 0]);
                $balance = StockBalance::lockForUpdate()->findOrFail($balance->id);
                if ((int) $balance->unit_id !== (int) $first->stock_unit_id) $this->fail('The stock unit does not match the existing balance.');
                foreach ($pairLines as $line) {
                    $layer = StockLayer::create([
                        'opening_stock_line_id' => $line->id, 'item_id' => $line->item_id, 'location_id' => $line->location_id,
                        'unit_id' => $line->stock_unit_id, 'fifo_date' => $line->fifo_date,
                        'original_quantity' => $line->stock_quantity, 'remaining_quantity' => $line->stock_quantity,
                        'unit_cost' => $line->stock_unit_cost, 'original_value' => $line->total_value, 'remaining_value' => $line->total_value,
                    ]);
                    $this->movement($line, $layer, 'opening', $opening->opening_date->toDateString(), $line->stock_quantity, $line->total_value, $userId);
                    $quantity = BigDecimal::of($balance->quantity)->plus($line->stock_quantity);
                    $value = BigDecimal::of($balance->value)->plus($line->total_value);
                    if ($quantity->isGreaterThan('99999999999999.999999') || $value->isGreaterThan('9999999999999999.99999999')) $this->fail('The combined opening balance exceeds the supported range.');
                    $balance->quantity = (string) $quantity;
                    $balance->value = (string) $value;
                }
                $balance->save();
            }
            $opening->update(['status' => 'posted', 'posted_by' => $userId, 'posted_at' => now(), 'updated_by' => $userId]);
            return $opening;
        });
    }

    public function reverse(OpeningStock $opening, string $reason, int $userId): OpeningStock
    {
        return DB::transaction(function () use ($opening, $reason, $userId) {
            $opening = OpeningStock::lockForUpdate()->findOrFail($opening->id);
            if ($opening->status === 'reversed') return $opening;
            if ($opening->status !== 'posted') $this->fail('Only posted opening stock can be reversed.');
            if (trim($reason) === '') $this->fail('Provide a reason for reversing opening stock.');
            $lines = $opening->lines()->orderBy('item_id')->orderBy('location_id')->get();
            Item::whereIn('id', $lines->pluck('item_id'))->orderBy('id')->lockForUpdate()->get();
            foreach ($lines as $line) {
                $layer = StockLayer::where('opening_stock_line_id', $line->id)->lockForUpdate()->firstOrFail();
                if (!BigDecimal::of($layer->remaining_quantity)->isEqualTo($layer->original_quantity) || !BigDecimal::of($layer->remaining_value)->isEqualTo($layer->original_value)) {
                    $this->fail('This opening has consumed or changed FIFO layers and cannot be reversed.');
                }
                $balance = StockBalance::where('item_id', $line->item_id)->where('location_id', $line->location_id)->lockForUpdate()->firstOrFail();
                $quantity = BigDecimal::of($balance->quantity)->minus($layer->original_quantity);
                $value = BigDecimal::of($balance->value)->minus($layer->original_value);
                if ($quantity->isLessThan(0) || $value->isLessThan(0)) $this->fail('The balance cannot support this reversal.');
                $balance->update(['quantity' => (string) $quantity, 'value' => (string) $value]);
                $this->movement($line, $layer, 'opening_reversal', today()->toDateString(), (string) BigDecimal::of($layer->original_quantity)->negated(), (string) BigDecimal::of($layer->original_value)->negated(), $userId);
                $layer->update(['remaining_quantity' => 0, 'remaining_value' => 0]);
            }
            DB::table('stock_opening_positions')->where('opening_stock_id', $opening->id)->delete();
            $opening->update(['status' => 'reversed', 'reversed_by' => $userId, 'reversed_at' => now(), 'reversal_reason' => $reason, 'updated_by' => $userId]);
            return $opening;
        });
    }

    private function normalize(array $line, $units, $items, $locations): array
    {
        $item = $items[$line['item_id']] ?? null;
        $location = $locations[$line['location_id']] ?? null;
        if (!$item || !$item->active || !$item->base_unit_id || !$location || !$location->active) $this->fail('Select active items with stock units and active locations.');
        $conversion = $this->converter->convert((string) $line['quantity'], (int) $line['unit_id'], (int) $item->base_unit_id, $units);
        $total = BigDecimal::of($line['quantity'])->multipliedBy($line['unit_cost'])->toScale(8, RoundingMode::HALF_UP);
        $unitCost = $total->dividedBy($conversion['quantity'], 10, RoundingMode::HALF_UP);
        if ($total->isLessThan(0) || $total->isGreaterThan('9999999999999999.99999999') || $unitCost->isGreaterThan('99999999999999.9999999999')) $this->fail('The opening stock value or unit cost is outside the supported range.');
        return [
            'item_id' => $item->id, 'location_id' => $location->id, 'unit_id' => (int) $line['unit_id'], 'stock_unit_id' => (int) $item->base_unit_id,
            'quantity' => (string) BigDecimal::of($line['quantity'])->toScale(6), 'unit_cost' => (string) BigDecimal::of($line['unit_cost'])->toScale(8),
            'stock_quantity' => $conversion['quantity'], 'stock_unit_cost' => (string) $unitCost, 'total_value' => (string) $total,
            'fifo_date' => $line['fifo_date'], 'item_code' => $item->item_code, 'item_name' => $item->name ?? $item->description,
            'location_code' => $location->code, 'location_name' => $location->name,
            'unit_code' => $units[$line['unit_id']]->code, 'stock_unit_code' => $units[$item->base_unit_id]->code,
            'conversion_snapshot' => $conversion['snapshot'], 'unit_path_ids' => $conversion['ids'],
        ];
    }

    private function lockMasters(array $lines): array
    {
        return [Unit::orderBy('id')->lockForUpdate()->get()->keyBy('id'),
            Item::whereIn('id', array_column($lines, 'item_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id'),
            StockLocation::whereIn('id', array_column($lines, 'location_id'))->orderBy('id')->lockForUpdate()->get()->keyBy('id')];
    }

    private function movement($line, StockLayer $layer, string $type, string $date, string $quantity, string $value, int $userId): void
    {
        StockMovement::create(['opening_stock_line_id' => $line->id, 'stock_layer_id' => $layer->id, 'item_id' => $line->item_id,
            'location_id' => $line->location_id, 'unit_id' => $line->stock_unit_id, 'type' => $type,
            'movement_date' => $date, 'quantity' => $quantity, 'value' => $value, 'created_by' => $userId]);
    }

    private function requireDraft(OpeningStock $opening): void
    {
        if ($opening->status !== 'draft') $this->fail('Posted or reversed opening stock cannot be edited.');
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['opening_stock' => $message]);
    }
}
