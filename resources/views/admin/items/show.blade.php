@extends('layouts.admin')
@section('title', $item->name ?? $item->description)
@section('page-title', 'Item Details')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('items.index') }}">Items</a></li><li class="breadcrumb-item active">{{ $item->item_code }}</li>
@endsection
@section('content')
@include('admin.item-masters._messages')
<div class="card">
    <div class="card-header d-flex align-items-center"><h3 class="card-title">{{ $item->item_code }} — {{ $item->name ?? $item->description }}</h3>@if(Auth::user()->hasAnyPermission(['manage-items', 'full-access']))<a class="btn btn-primary btn-sm ml-auto" href="{{ route('items.edit', $item) }}"><i class="fas fa-edit mr-1"></i>Edit Item</a>@endif</div>
    <div class="card-body">
        <div class="row"><div class="col-md-4"><dl><dt>Category</dt><dd>{{ $item->itemCategory?->name ?? 'Not assigned' }}</dd></dl></div><div class="col-md-4"><dl><dt>Unit</dt><dd>{{ $item->baseUnit?->code ?? 'Not assigned' }}{{ $item->baseUnit ? ' — '.$item->baseUnit->name : '' }}</dd></dl></div><div class="col-md-4"><dl><dt>Status</dt><dd><span class="badge badge-{{ $item->active ? 'success' : 'secondary' }}">{{ $item->active ? 'Active' : 'Inactive' }}</span></dd></dl></div></div>
        <dl class="mb-0"><dt>Description</dt><dd class="mb-0" style="white-space:pre-wrap">{{ $item->notes ?: '—' }}</dd></dl>
    </div>
</div>
<a class="btn btn-default" href="{{ route('items.index') }}">Back to Items</a>
@endsection
