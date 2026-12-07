<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ItemRequest;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        $query = Item::with(['itemCategory', 'baseUnit']);
        if ($search = $request->string('search')->trim()->value()) $query->where(fn($q) => $q->where('item_code', 'like', "%$search%")->orWhere('name', 'like', "%$search%"));
        if ($request->filled('category_id')) $query->where('category_id', $request->input('category_id'));
        if (in_array($request->input('status'), ['0', '1'], true)) $query->where('active', $request->input('status'));
        return view('admin.items.index', ['items' => $query->orderBy('item_code')->paginate(15)->withQueryString(), 'categories' => ItemCategory::orderBy('name')->get()]);
    }

    public function create()
    {
        return $this->form(new Item(['active' => true]));
    }

    public function edit(Item $item)
    {
        return $this->form($item);
    }

    private function form(Item $item)
    {
        return view('admin.items.form', ['item' => $item, 'categories' => ItemCategory::orderByDesc('active')->orderBy('name')->get(), 'units' => Unit::orderByDesc('active')->orderBy('name')->get()]);
    }

    public function store(ItemRequest $request)
    {
        $item = $this->save($request, new Item());
        return redirect()->route('items.show', $item)->with('success', 'Item created.');
    }

    public function update(ItemRequest $request, Item $item)
    {
        $item = $this->save($request, $item);
        return redirect()->route('items.show', $item)->with('success', 'Item updated.');
    }

    private function save(ItemRequest $request, Item $item): Item
    {
        return DB::transaction(function () use ($request, $item) {
            Unit::orderBy('id')->lockForUpdate()->get();
            if ($item->exists) $item = Item::lockForUpdate()->findOrFail($item->id);
            $data = $request->validated();
            if ($item->exists && (int) $item->base_unit_id !== (int) $data['base_unit_id'] && \App\Models\StockMovement::where('item_id', $item->id)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['base_unit_id' => 'The stock unit cannot change after inventory has been posted.']);
            }
            if ($item->exists && !filter_var($data['active'], FILTER_VALIDATE_BOOLEAN) && \App\Models\StockBalance::where('item_id', $item->id)->where('quantity', '>', 0)->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['active' => 'An item holding stock cannot be deactivated.']);
            }
            $category = ItemCategory::findOrFail($data['category_id']);
            $base = Unit::findOrFail($data['base_unit_id']);
            $item->fill(collect($data)->except('conversions')->all());
            // Retain the display fields read by existing reports; no stock workflows are linked.
            $item->description = $data['name'];
            $item->category = $category->name;
            $item->unit = $base->code;
            if (!$item->exists) $item->created_by = $request->user()->id;
            $item->updated_by = $request->user()->id;
            $item->save();
            return $item;
        });
    }

    public function show(Item $item)
    {
        $item->load(['itemCategory', 'baseUnit']);
        return view('admin.items.show', compact('item'));
    }
}
