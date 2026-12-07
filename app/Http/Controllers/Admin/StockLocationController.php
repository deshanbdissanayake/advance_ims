<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StockLocationRequest;
use App\Models\StockLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockLocationController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:255', 'type' => 'nullable|in:main,store,used', 'status' => 'nullable|in:0,1']);
        $query = StockLocation::query();
        if ($search = $request->string('search')->trim()->value()) $query->where(fn($q) => $q->where('code', 'like', "%$search%")->orWhere('name', 'like', "%$search%"));
        if ($request->filled('type')) $query->where('type', $request->input('type'));
        if ($request->filled('status')) $query->where('active', $request->input('status'));
        return view('admin.locations.index', ['locations' => $query->orderBy('type')->orderBy('name')->paginate(15)->withQueryString()]);
    }

    public function create() { return view('admin.locations.form', ['location' => new StockLocation(['active' => true, 'type' => 'store'])]); }
    public function edit(StockLocation $location) { return view('admin.locations.form', compact('location')); }

    public function store(StockLocationRequest $request)
    {
        StockLocation::create($request->validated() + ['created_by' => $request->user()->id, 'updated_by' => $request->user()->id]);
        return redirect()->route('locations.index')->with('success', 'Location created.');
    }

    public function update(StockLocationRequest $request, StockLocation $location)
    {
        DB::transaction(function () use ($request, $location) {
            $location = StockLocation::lockForUpdate()->findOrFail($location->id);
            if ($location->type === 'main' && ($request->input('type') !== 'main' || !$request->boolean('active'))) {
                throw ValidationException::withMessages(['type' => 'Keep the main store active and classified as Main store.']);
            }
            if (!$request->boolean('active') && $location->balances()->where(fn($q) => $q->where('quantity', '>', 0)->orWhere('value', '>', 0))->exists()) {
                throw ValidationException::withMessages(['active' => 'A location holding stock cannot be deactivated.']);
            }
            $location->update($request->validated() + ['updated_by' => $request->user()->id]);
        });
        return redirect()->route('locations.index')->with('success', 'Location updated.');
    }
}
