@extends('layouts.admin')
@section('title', 'Opening Stock')
@section('page-title', 'Opening Stock')
@section('content')
@include('admin.item-masters._messages')
<div class="alert alert-info">Enter the stock you already have. Drafts do not affect stock; posting creates balances and FIFO cost layers. Use separate lines for different costs or original receipt dates.</div>
<div class="card"><div class="card-header d-flex align-items-center"><h3 class="card-title">Opening stock documents</h3>@if(Auth::user()->hasAnyPermission(['manage-opening-stock','full-access']))<a href="{{ route('opening-stock.create') }}" class="btn btn-primary btn-sm ml-auto">Add Opening Stock</a>@endif</div>
    <div class="card-body border-bottom"><form method="GET" class="row align-items-end"><div class="form-group col-md-6 mb-md-0"><label for="search">Search</label><input id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Document number or reference"></div><div class="form-group col-md-3 mb-md-0"><label for="status">Status</label><select id="status" name="status" class="form-control"><option value="">All statuses</option>@foreach(['draft','posted','reversed'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></div><div class="col-md-3"><button class="btn btn-primary">Filter</button> <a class="btn btn-default" href="{{ route('opening-stock.index') }}">Reset</a></div></form></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Document</th><th>Opening date</th><th>Reference</th><th>Lines</th><th>Total value</th><th>Status</th><th>Created by</th></tr></thead><tbody>
        @forelse($openings as $opening)<tr><td><a href="{{ route('opening-stock.show', $opening) }}">{{ $opening->number }}</a></td><td>{{ $opening->opening_date->format('Y-m-d') }}</td><td>{{ $opening->reference ?: '—' }}</td><td>{{ $opening->lines_count }}</td><td>{{ \App\Support\InventoryNumber::format($opening->lines_sum_total_value) }}</td><td><span class="badge badge-{{ ['draft'=>'secondary','posted'=>'success','reversed'=>'warning'][$opening->status] }}">{{ ucfirst($opening->status) }}</span></td><td>{{ $opening->creator?->name ?? '—' }}</td></tr>
        @empty<tr><td colspan="7" class="text-center text-muted p-4">No opening stock documents yet.</td></tr>@endforelse
    </tbody></table></div>@if($openings->hasPages())<div class="card-footer">{{ $openings->links() }}</div>@endif
</div>
@endsection
