<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TaxClassController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => ['nullable', Rule::in(['percentage', 'fixed'])],
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $query = TaxClass::withCount('vendors');

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $taxClasses = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.tax-classes.index', compact('taxClasses'));
    }

    public function create()
    {
        $taxClass = new TaxClass([
            'amount' => 0,
            'type' => 'percentage',
            'status' => 'active',
        ]);

        return view('admin.tax-classes.create', compact('taxClass'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        TaxClass::create($validated);

        return redirect()
            ->route('tax-classes.index')
            ->with('success', 'Tax class created successfully.');
    }

    public function show(TaxClass $taxClass)
    {
        $taxClass->load('vendors');

        return view('admin.tax-classes.show', compact('taxClass'));
    }

    public function edit(TaxClass $taxClass)
    {
        return view('admin.tax-classes.edit', compact('taxClass'));
    }

    public function update(Request $request, TaxClass $taxClass)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'type' => ['required', Rule::in(['percentage', 'fixed'])],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        DB::transaction(function () use ($taxClass, $validated) {
            $taxClass = TaxClass::lockForUpdate()->findOrFail($taxClass->id);
            $taxClass->update($validated);
        });

        return redirect()
            ->route('tax-classes.index')
            ->with('success', 'Tax class updated successfully.');
    }

    public function destroy(TaxClass $taxClass)
    {
        DB::transaction(function () use ($taxClass) {
            $taxClass = TaxClass::lockForUpdate()->findOrFail($taxClass->id);
            $taxClass->vendors()->detach();
            $taxClass->delete();
        });

        return redirect()
            ->route('tax-classes.index')
            ->with('success', 'Tax class deleted successfully.');
    }
}
