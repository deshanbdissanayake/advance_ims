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
        if (!$request->boolean('active') && ($unit->baseItems()->where('active', true)->exists() || $unit->dependentUnits()->where('active', true)->exists())) {
            throw ValidationException::withMessages(['active' => 'Deactivate or reassign active items and conversions using this unit first.']);
        }
        $unit->update($this->unitData($request) + ['updated_by' => $request->user()->id]);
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
