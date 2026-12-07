<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemMasterRecordRequest;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    public function index(Request $request)
    {
        $query = Unit::with('conversionUnit')->withCount('baseItems');
        if ($search = $request->string('search')->trim()->value()) $query->where(fn($q) => $q->where('code', 'like', "%$search%")->orWhere('name', 'like', "%$search%"));
        if (in_array($request->input('status'), ['0', '1'], true)) $query->where('active', $request->input('status'));
        return view('admin.item-masters.index', ['records' => $query->orderBy('name')->paginate(15)->withQueryString(), 'type' => 'units']);
    }

    public function create()
    {
        return $this->form(new Unit(['active' => true, 'allows_fractional' => false]));
    }

    public function store(ItemMasterRecordRequest $request)
    {
        Unit::create($this->unitData($request) + ['created_by' => $request->user()->id, 'updated_by' => $request->user()->id]);
        return redirect()->route('units.index')->with('success', 'Unit created.');
    }

    public function edit(Unit $unit)
    {
        return $this->form($unit);
    }

    public function update(ItemMasterRecordRequest $request, Unit $unit)
    {
        \Illuminate\Support\Facades\DB::transaction(function () use ($request, $unit) {
            $units = Unit::orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $unit = $units[$unit->id];
            $visited = [$unit->id];
            $next = $request->filled('conversion_unit_id') ? $request->integer('conversion_unit_id') : null;
            while ($next !== null) {
                if (in_array($next, $visited)) throw ValidationException::withMessages(['conversion_unit_id' => 'Circular unit conversions are not allowed.']);
                $visited[] = $next;
                $target = $units[$next] ?? null;
                if (!$target || ($request->boolean('active') && !$target->active)) throw ValidationException::withMessages(['conversion_unit_id' => 'Select an active conversion unit.']);
                $next = $target->conversion_unit_id;
            }
            $proposed = clone $unit;
            $proposed->fill($this->unitData($request));
            if ($proposed->isDirty(['code', 'allows_fractional', 'conversion_unit_id', 'conversion_quantity', 'converted_quantity']) && \App\Models\OpeningStockLine::whereJsonContains('unit_path_ids', $unit->id)->whereHas('openingStock', fn($q) => $q->whereIn('status', ['posted', 'reversed']))->exists()) {
                throw ValidationException::withMessages(['conversion_unit_id' => 'This unit definition is used by posted inventory. Create a new unit for a different conversion.']);
            }
            if (!$request->boolean('active') && ($unit->baseItems()->where('active', true)->exists() || $unit->dependentUnits()->where('active', true)->exists())) {
                throw ValidationException::withMessages(['active' => 'Deactivate or reassign active items and conversions using this unit first.']);
            }
            $unit->update($this->unitData($request) + ['updated_by' => $request->user()->id]);
        });
        return redirect()->route('units.index')->with('success', 'Unit updated.');
    }

    private function unitData(ItemMasterRecordRequest $request): array
    {
        $data = $request->validated();
        if (!$request->filled('conversion_unit_id')) {
            $data['conversion_unit_id'] = $data['conversion_quantity'] = $data['converted_quantity'] = null;
        }
        return $data;
    }

    private function form(Unit $unit)
    {
        return view('admin.item-masters.form', ['record' => $unit, 'type' => 'units', 'units' => Unit::where('id', '!=', $unit->id ?? 0)->orderBy('code')->get()]);
    }
}
