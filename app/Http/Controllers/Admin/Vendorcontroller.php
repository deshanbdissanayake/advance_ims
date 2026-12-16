<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaxClass;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VendorController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:255',
            'status' => ['nullable', Rule::in(['active', 'inactive'])],
        ]);

        $query = Vendor::withCount('taxClasses');

        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $vendors = $query->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.vendors.index', compact('vendors'));
    }

    public function create()
    {
        $vendor = new Vendor(['status' => 'active']);
        $taxClasses = TaxClass::orderBy('name')->get();

        return view('admin.vendors.create', compact('vendor', 'taxClasses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:50|unique:vendors,code',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'tax_classes' => 'nullable|array',
            'tax_classes.*' => [
                'integer',
                'distinct',
                Rule::exists('tax_classes', 'id'),
            ],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $vendor = Vendor::create([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);

            $vendor->taxClasses()->sync($validated['tax_classes'] ?? []);
        });

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor created successfully.');
    }

    public function show(Vendor $vendor)
    {
        $vendor->load('taxClasses');

        return view('admin.vendors.show', compact('vendor'));
    }

    public function edit(Vendor $vendor)
    {
        $vendor->load('taxClasses');
        // Load all tax classes so an already-assigned inactive class remains visible.
        $taxClasses = TaxClass::orderBy('name')->get();

        return view('admin.vendors.edit', compact('vendor', 'taxClasses'));
    }

    public function update(Request $request, Vendor $vendor)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('vendors', 'code')->ignore($vendor->id),
            ],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'tax_classes' => 'nullable|array',
            'tax_classes.*' => [
                'integer',
                'distinct',
                Rule::exists('tax_classes', 'id'),
            ],
        ]);

        DB::transaction(function () use ($request, $vendor, $validated) {
            $vendor = Vendor::lockForUpdate()->findOrFail($vendor->id);

            $vendor->update([
                'code' => $validated['code'],
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
                'status' => $validated['status'],
                'updated_by' => $request->user()->id,
            ]);

            $vendor->taxClasses()->sync($validated['tax_classes'] ?? []);
        });

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor updated successfully.');
    }

    public function destroy(Vendor $vendor)
    {
        DB::transaction(function () use ($vendor) {
            $vendor = Vendor::lockForUpdate()->findOrFail($vendor->id);
            $vendor->taxClasses()->detach();
            $vendor->delete();
        });

        return redirect()
            ->route('vendors.index')
            ->with('success', 'Vendor deleted successfully.');
    }
}
