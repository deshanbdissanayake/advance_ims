<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\OpeningStockRequest;
use App\Models\Item;
use App\Models\OpeningStock;
use App\Models\StockLocation;
use App\Models\Unit;
use App\Services\OpeningStockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OpeningStockController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['search' => 'nullable|string|max:255', 'status' => 'nullable|in:draft,posted,reversed']);
        $query = OpeningStock::with('creator')->withCount('lines')->withSum('lines', 'total_value');
        if ($search = $request->string('search')->trim()->value()) $query->where(fn($q) => $q->where('number', 'like', "%$search%")->orWhere('reference', 'like', "%$search%"));
        if ($request->filled('status')) $query->where('status', $request->input('status'));
        return view('admin.opening-stock.index', ['openings' => $query->orderByDesc('id')->paginate(15)->withQueryString()]);
    }

    public function create() { return $this->form(new OpeningStock(['opening_date' => today()])); }

    public function edit(OpeningStock $opening)
    {
        if ($opening->status !== 'draft') return redirect()->route('opening-stock.show', $opening)->with('error', 'Only drafts can be edited.');
        $opening->load('lines');
        return $this->form($opening);
    }

    private function form(OpeningStock $opening)
    {
        return view('admin.opening-stock.form', ['opening' => $opening, 'items' => Item::active()->whereNotNull('base_unit_id')->with('baseUnit')->orderBy('item_code')->get(),
            'locations' => StockLocation::where('active', true)->orderBy('name')->get(), 'units' => Unit::where('active', true)->orderBy('code')->get()]);
    }

    public function store(OpeningStockRequest $request, OpeningStockService $service) { return $this->save($request, $service); }
    public function update(OpeningStockRequest $request, OpeningStock $opening, OpeningStockService $service) { return $this->save($request, $service, $opening); }

    private function save(OpeningStockRequest $request, OpeningStockService $service, ?OpeningStock $opening = null)
    {
        $post = $request->input('action') === 'post';
        if ($post) abort_unless($request->user()->hasAnyPermission(['post-opening-stock', 'full-access']), 403);
        $opening = DB::transaction(function () use ($request, $service, $opening, $post) {
            $opening = $service->saveDraft($request->validated(), $request->user()->id, $opening);
            return $post ? $service->post($opening, $request->user()->id) : $opening;
        });
        return redirect()->route('opening-stock.show', $opening)->with('success', $post ? 'Opening stock posted. Balances and FIFO layers are updated.' : 'Draft saved. Stock has not changed.');
    }

    public function show(OpeningStock $opening)
    {
        $opening->load(['lines', 'creator', 'poster', 'reverser']);
        return view('admin.opening-stock.show', compact('opening'));
    }

    public function post(OpeningStock $opening, Request $request, OpeningStockService $service)
    {
        $service->post($opening, $request->user()->id);
        return redirect()->route('opening-stock.show', $opening)->with('success', 'Opening stock is posted.');
    }

    public function reverse(OpeningStock $opening, Request $request, OpeningStockService $service)
    {
        $data = $request->validate(['reason' => 'required|string|max:1000']);
        $service->reverse($opening, $data['reason'], $request->user()->id);
        return redirect()->route('opening-stock.show', $opening)->with('success', 'Opening stock reversed. The original document and its audit trail are retained.');
    }
}
