<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockBalance;
use App\Models\StockLayer;
use App\Models\StockLocation;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockEnquiryController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['item_id' => 'nullable|integer|exists:items,id', 'location_id' => 'nullable|integer|exists:locations,id',
            'mode' => 'nullable|in:balances,layers,movements', 'from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d'.($request->filled('from') ? '|after_or_equal:from' : '')]);
        $mode = $request->input('mode', 'balances');
        $query = match ($mode) {
            'layers' => StockLayer::with(['item', 'location', 'unit', 'openingStockLine.openingStock'])->where('remaining_quantity', '>', 0)->orderBy('fifo_date')->orderBy('id'),
            'movements' => StockMovement::with(['openingStockLine.openingStock', 'item', 'location', 'unit'])->orderBy('movement_date')->orderBy('id'),
            default => StockBalance::with(['item', 'location', 'unit'])->orderBy('item_id')->orderBy('location_id'),
        };
        if ($request->filled('item_id')) $query->where('item_id', $request->input('item_id'));
        if ($request->filled('location_id')) $query->where('location_id', $request->input('location_id'));
        if ($mode === 'movements') {
            if ($request->filled('from')) $query->whereDate('movement_date', '>=', $request->input('from'));
            if ($request->filled('to')) $query->whereDate('movement_date', '<=', $request->input('to'));
        }
        $valueColumn = $mode === 'layers' ? 'remaining_value' : 'value';
        $totalValue = (clone $query)->reorder()->sum($valueColumn);
        return view('admin.stock.index', ['rows' => $query->paginate(20)->withQueryString(), 'mode' => $mode, 'totalValue' => $totalValue,
            'items' => Item::orderBy('item_code')->get(), 'locations' => StockLocation::orderBy('name')->get()]);
    }
}
