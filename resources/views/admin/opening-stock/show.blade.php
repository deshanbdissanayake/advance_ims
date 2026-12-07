@extends('layouts.admin')
@php
    $fmt = fn($value) => \App\Support\InventoryNumber::format($value);
    $total = $opening->lines->reduce(fn($sum,$line) => $sum->plus($line->total_value), \Brick\Math\BigDecimal::of(0));
@endphp
@section('title', $opening->number)
@section('page-title', $opening->number)
@section('content')
@include('admin.item-masters._messages')
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
<div class="card"><div class="card-header d-flex align-items-center"><h3 class="card-title">Opening stock <span class="badge badge-{{ ['draft'=>'secondary','posted'=>'success','reversed'=>'warning'][$opening->status] }} ml-2">{{ ucfirst($opening->status) }}</span></h3>
    @if($opening->status==='draft' && Auth::user()->hasAnyPermission(['manage-opening-stock','full-access']))<a class="btn btn-outline-primary btn-sm ml-auto" href="{{ route('opening-stock.edit', $opening) }}">Edit Draft</a>@endif
    </div><div class="card-body">
    <div class="row"><div class="col-md-3"><strong>Opening date</strong><p>{{ $opening->opening_date->format('Y-m-d') }}</p></div><div class="col-md-3"><strong>Reference</strong><p>{{ $opening->reference ?: '—' }}</p></div><div class="col-md-3"><strong>Total opening value</strong><p>{{ $fmt($total) }}</p></div><div class="col-md-3"><strong>Created by</strong><p>{{ $opening->creator?->name ?? '—' }}</p></div></div>
    @if($opening->notes)<div style="white-space:pre-wrap">{{ $opening->notes }}</div>@endif
    @if($opening->status==='draft')<div class="alert alert-info mb-0">This is a draft. Review entered units, converted stock quantities, costs, and FIFO dates. Stock changes only when you post.</div>@endif
    @if($opening->posted_at)<p class="text-muted mt-2 mb-0">Posted by {{ $opening->poster?->name ?? '—' }} at {{ $opening->posted_at->format('Y-m-d H:i') }} UTC.</p>@endif
    @if($opening->status==='reversed')<div class="alert alert-warning mt-3 mb-0"><strong>Reversed by {{ $opening->reverser?->name ?? '—' }}</strong> at {{ $opening->reversed_at->format('Y-m-d H:i') }} UTC.<br>{{ $opening->reversal_reason }}</div>@endif
    </div>
</div>
<div class="card"><div class="card-header"><h3 class="card-title">Quantity conversion &amp; FIFO cost layers</h3></div><div class="table-responsive"><table class="table table-bordered mb-0"><thead><tr><th>Item</th><th>Location</th><th>Entered quantity</th><th>Cost / entered unit</th><th>Stock quantity</th><th>Cost / stock unit</th><th>Layer value</th><th>FIFO date</th></tr></thead><tbody>
    @foreach($opening->lines as $line)<tr><td><strong>{{ $line->item_code }}</strong><br>{{ $line->item_name }}</td><td>{{ $line->location_code }}<br><small>{{ $line->location_name }}</small></td><td>{{ $fmt($line->quantity) }} {{ $line->unit_code }}</td><td>{{ $fmt($line->unit_cost) }}</td><td><strong>{{ $fmt($line->stock_quantity) }} {{ $line->stock_unit_code }}</strong></td><td>{{ $fmt($line->stock_unit_cost) }}</td><td>{{ $fmt($line->total_value) }}</td><td>{{ $line->fifo_date->format('Y-m-d') }}</td></tr>@endforeach
    </tbody><tfoot><tr><th colspan="6" class="text-right">Total value</th><th>{{ $fmt($total) }}</th><th></th></tr></tfoot></table></div><div class="card-footer text-muted">Layer values retain the original extended cost. Unit costs are displayed to ten decimal places where needed.</div></div>
@if($opening->status==='draft' && Auth::user()->hasAnyPermission(['post-opening-stock','full-access']))
<form method="POST" action="{{ route('opening-stock.post', $opening) }}" class="mb-3" onsubmit="return confirm('Post this opening stock? This creates inventory balances and FIFO layers. Posted quantities cannot be edited.');">@csrf<button class="btn btn-success">Post Opening Stock</button></form>
@endif
@if($opening->status==='posted' && Auth::user()->hasAnyPermission(['reverse-opening-stock','full-access']))
<div class="card collapsed-card"><div class="card-header"><h3 class="card-title">Correct this opening stock</h3><div class="card-tools"><button type="button" class="btn btn-tool" data-card-widget="collapse" aria-label="Expand reversal form"><i class="fas fa-plus"></i></button></div></div><div class="card-body"><p>Reverse an opening only while all its FIFO layers are unconsumed. The original document is retained. After reversal, enter a replacement opening if needed.</p><form method="POST" action="{{ route('opening-stock.reverse', $opening) }}" onsubmit="return confirm('Reverse this opening stock and remove its remaining quantities and values?');">@csrf<div class="form-group"><label for="reason">Reversal reason *</label><textarea id="reason" name="reason" class="form-control" rows="2" maxlength="1000" required>{{ old('reason') }}</textarea></div><button class="btn btn-outline-danger">Reverse Opening Stock</button></form></div></div>
@endif
<a class="btn btn-default" href="{{ route('opening-stock.index') }}">Back to Opening Stock</a>
@if(Auth::user()->hasAnyPermission(['view-stock','full-access']))<a class="btn btn-outline-primary" href="{{ route('stock.index') }}">View Stock</a>@endif
@endsection
