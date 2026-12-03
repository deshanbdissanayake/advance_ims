<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemMasterRecordRequest;
use App\Models\ItemCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ItemCategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ItemCategory::withCount('items');
        if ($search = $request->string('search')->trim()->value()) $query->where(fn($q) => $q->where('code', 'like', "%$search%")->orWhere('name', 'like', "%$search%"));
        if (in_array($request->input('status'), ['0', '1'], true)) $query->where('active', $request->input('status'));
        return view('admin.item-masters.index', ['records' => $query->orderBy('name')->paginate(15)->withQueryString(), 'type' => 'categories']);
    }

    public function create()
    {
        return view('admin.item-masters.form', ['record' => new ItemCategory(['active' => true]), 'type' => 'categories']);
    }

    public function store(ItemMasterRecordRequest $request)
    {
        ItemCategory::create($request->validated() + ['created_by' => $request->user()->id, 'updated_by' => $request->user()->id]);
        return redirect()->route('item-categories.index')->with('success', 'Category created.');
    }

    public function edit(ItemCategory $category)
    {
        return view('admin.item-masters.form', ['record' => $category, 'type' => 'categories']);
    }

    public function update(ItemMasterRecordRequest $request, ItemCategory $category)
    {
        if (!$request->boolean('active') && $category->items()->where('active', true)->exists()) {
            throw ValidationException::withMessages(['active' => 'Deactivate or reassign the active items in this category first.']);
        }
        $category->update($request->validated() + ['updated_by' => $request->user()->id]);
        return redirect()->route('item-categories.index')->with('success', 'Category updated.');
    }
}
