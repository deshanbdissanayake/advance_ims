<?php

namespace App\Services;

use App\Models\Unit;
use Brick\Math\BigRational;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class StockUnitConverter
{
    public function convert(string $quantity, int $sourceId, int $targetId, Collection $units): array
    {
        [$sourceRoot, $sourceRate, $sourcePath] = $this->path($sourceId, $units);
        [$targetRoot, $targetRate, $targetPath] = $this->path($targetId, $units);
        if ($sourceRoot !== $targetRoot) throw ValidationException::withMessages(['lines' => 'The entered unit has no conversion path to the item’s stock unit.']);
        try {
            $entered = BigRational::of($quantity);
            if (!$units[$sourceId]->allows_fractional) $entered->toScale(0);
            $converted = $entered->multipliedBy($sourceRate)->dividedBy($targetRate)->toScale(6);
            if (!$units[$targetId]->allows_fractional) $converted->toScale(0);
        } catch (\Brick\Math\Exception\MathException $e) {
            throw ValidationException::withMessages(['lines' => 'The quantity must respect the units’ whole/fractional settings and convert exactly to at most six decimal places.']);
        }
        if ($converted->isLessThanOrEqualTo(0) || $converted->isGreaterThan('99999999999999.999999')) {
            throw ValidationException::withMessages(['lines' => 'The converted quantity is outside the supported stock range.']);
        }
        $ids = array_values(array_unique(array_merge($sourcePath, $targetPath)));
        sort($ids);
        $snapshot = [];
        foreach ($ids as $id) {
            $unit = $units[$id];
            $snapshot[] = ['id' => $id, 'code' => $unit->code, 'allows_fractional' => $unit->allows_fractional,
                'conversion_unit_id' => $unit->conversion_unit_id === null ? null : (int) $unit->conversion_unit_id,
                'conversion_quantity' => $unit->conversion_quantity, 'converted_quantity' => $unit->converted_quantity];
        }
        return ['quantity' => (string) $converted, 'snapshot' => $snapshot, 'ids' => $ids];
    }

    private function path(int $id, Collection $units): array
    {
        $rate = BigRational::of(1);
        $path = [];
        while (true) {
            if (in_array($id, $path, true) || !isset($units[$id]) || !$units[$id]->active) {
                throw ValidationException::withMessages(['lines' => 'A unit in the conversion path is inactive, missing, or circular.']);
            }
            $path[] = $id;
            $unit = $units[$id];
            if ($unit->conversion_unit_id === null) return [$id, $rate, $path];
            if (!$unit->conversion_quantity || !$unit->converted_quantity || BigRational::of($unit->conversion_quantity)->isLessThanOrEqualTo(0) || BigRational::of($unit->converted_quantity)->isLessThanOrEqualTo(0)) {
                throw ValidationException::withMessages(['lines' => 'The unit conversion definition is invalid.']);
            }
            $rate = $rate->multipliedBy($unit->converted_quantity)->dividedBy($unit->conversion_quantity);
            $id = (int) $unit->conversion_unit_id;
        }
    }
}
