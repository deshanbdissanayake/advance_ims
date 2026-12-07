@extends('layouts.admin')
@php($fmt = fn($value) => \App\Support\InventoryNumber::format($value))
@section('title', 'Stock Enquiry')
@section('page-title', 'Stock Enquiry')
@section('content')
@include('admin.item-masters._messages')
<div class="alert alert-info">Balances include posted opening stock. Requisition issues, returns, and purchasing receipts will be connected in a later phase.</div>
<div class="card"><div class="card-header p-0"><ul class="nav nav-tabs">@foreach(['balances'=>'Stock Balances','layers'=>'FIFO Layers','movements'=>'Movement History'] as $key=>$label)<li class="nav-item"><a class="nav-link {{ $mode===$key ? 'active' : '' }}" href="{{ route('stock.index', array_merge(request()->only('item_id','location_id'), ['mode'=>$key])) }}">{{ $label }}</a></li>@endforeach</ul></div>
    <div class="card-body"><form method="GET" action="{{ route('stock.index') }}" class="row align-items-end"><input type="hidden" name="mode" value="{{ $mode }}">
        <div class="form-group col-md-4"><label for="item_id">Item</label><select id="item_id" name="item_id" class="form-control searchable-master-select" data-placeholder="All items"><option value=""></option>@foreach($items as $item)<option value="{{ $item->id }}" @selected((string) request('item_id')===(string) $item->id)>{{ $item->item_code }} — {{ $item->name ?? $item->description }}</option>@endforeach</select></div>
        <div class="form-group col-md-4"><label for="location_id">Location</label><select id="location_id" name="location_id" class="form-control searchable-master-select" data-placeholder="All locations"><option value=""></option>@foreach($locations as $location)<option value="{{ $location->id }}" @selected((string) request('location_id')===(string) $location->id)>{{ $location->code }} — {{ $location->name }}</option>@endforeach</select></div>
        @if($mode==='movements')<div class="form-group col-md-2"><label for="from">From</label><input id="from" name="from" type="date" class="form-control" value="{{ request('from') }}"></div><div class="form-group col-md-2"><label for="to">To</label><input id="to" name="to" type="date" class="form-control" value="{{ request('to') }}"></div>@endif
        <div class="form-group col-md-4"><button class="btn btn-primary">Filter</button> <a class="btn btn-default" href="{{ route('stock.index', ['mode'=>$mode]) }}">Reset</a></div>
    </form><div class="d-flex justify-content-between align-items-center"><strong>{{ $mode==='movements' ? 'Net value of filtered movements' : 'Total remaining stock value' }}: {{ $fmt($totalValue) }}</strong><small class="text-muted">{{ $rows->total() }} record(s)</small></div></div>
    <div class="table-responsive"><table class="table table-hover mb-0"><thead><tr>
        @if($mode==='movements')<th>Date</th><th>Document</th><th>Movement</th>@endif
        <th>Item</th><th>Location</th>
        @if($mode==='layers')<th>FIFO date</th><th>Opening document</th><th>Original quantity</th><th>Remaining quantity</th><th>Unit cost</th><th>Remaining value</th>
        @elseif($mode==='movements')<th>Quantity change</th><th>Value change</th>
        @else<th>Quantity on hand</th><th>Stock value</th>@endif
    </tr></thead><tbody>
        @forelse($rows as $row)
        <tr>
            @if($mode==='movements')<td>{{ $row->movement_date->format('Y-m-d') }}</td><td>@if(Auth::user()->hasAnyPermission(['view-opening-stock','manage-opening-stock','post-opening-stock','reverse-opening-stock','full-access']))<a href="{{ route('opening-stock.show', $row->openingStockLine->openingStock) }}">{{ $row->openingStockLine->openingStock->number }}</a>@else{{ $row->openingStockLine->openingStock->number }}@endif</td><td>{{ $row->type==='opening' ? 'Opening stock' : 'Opening reversal' }}</td>@endif
            <td><strong>{{ $mode==='movements' ? $row->openingStockLine->item_code : $row->item->item_code }}</strong><br><small>{{ $mode==='movements' ? $row->openingStockLine->item_name : ($row->item->name ?? $row->item->description) }}</small></td>
            <td>{{ $mode==='movements' ? $row->openingStockLine->location_code : $row->location->code }}<br><small>{{ $mode==='movements' ? $row->openingStockLine->location_name : $row->location->name }}</small></td>
            @if($mode==='layers')<td>{{ $row->fifo_date->format('Y-m-d') }}</td><td>{{ $row->openingStockLine->openingStock->number }}</td><td>{{ $fmt($row->original_quantity) }} {{ $row->unit->code }}</td><td>{{ $fmt($row->remaining_quantity) }} {{ $row->unit->code }}</td><td>{{ $fmt($row->unit_cost) }}</td><td>{{ $fmt($row->remaining_value) }}</td>
            @elseif($mode==='movements')<td class="{{ str_starts_with($row->quantity, '-') ? 'text-danger' : 'text-success' }}">{{ $fmt($row->quantity) }} {{ $row->openingStockLine->stock_unit_code }}</td><td>{{ $fmt($row->value) }}</td>
            @else<td>{{ $fmt($row->quantity) }} {{ $row->unit->code }}</td><td>{{ $fmt($row->value) }}</td>@endif
        </tr>
        @empty<tr><td colspan="11" class="text-center text-muted p-5">No stock records match this view. Save and post opening stock to establish inventory.</td></tr>@endforelse
    </tbody></table></div>@if($rows->hasPages())<div class="card-footer">{{ $rows->links() }}</div>@endif
</div>
@endsection
@include('admin.item-masters._searchable-selects')
