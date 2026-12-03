@extends('layouts.admin')
@section('title', 'Items')
@section('page-title', 'Items')
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item">Item Masters</li><li class="breadcrumb-item active">Items</li>
@endsection
@section('content')
@php($canManage = Auth::user()->hasAnyPermission(['manage-items', 'full-access']))
@include('admin.item-masters._messages')
<div class="card">
    <div class="card-header d-flex align-items-center"><h3 class="card-title">Item catalogue</h3>@if($canManage)<a class="btn btn-primary btn-sm ml-auto" href="{{ route('items.create') }}"><i class="fas fa-plus mr-1"></i>Add Item</a>@endif</div>
    <div class="card-body border-bottom">
        <form action="{{ route('items.index') }}" method="GET" class="row align-items-end">
            <div class="form-group col-md-4 mb-md-0"><label for="search">Search</label><input id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Item code or name"></div>
            <div class="form-group col-md-3 mb-md-0"><label for="category_id">Category</label><select id="category_id" name="category_id" class="form-control"><option value="">All categories</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div>
            <div class="form-group col-md-2 mb-md-0"><label for="status">Status</label><select id="status" name="status" class="form-control"><option value="">All</option><option value="1" @selected(request('status') === '1')>Active</option><option value="0" @selected(request('status') === '0')>Inactive</option></select></div>
            <div class="col-md-3"><button class="btn btn-primary">Filter</button> <a class="btn btn-default" href="{{ route('items.index') }}">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Item code</th><th>Name</th><th>Category</th><th>Unit</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>@forelse($items as $item)
        <tr><td><a href="{{ route('items.show', $item) }}"><strong>{{ $item->item_code }}</strong></a></td><td>{{ $item->name ?? $item->description }}</td><td>{{ $item->itemCategory?->name ?? 'Not assigned' }}</td><td>{{ $item->baseUnit?->code ?? 'Not assigned' }}</td><td><span class="badge badge-{{ $item->active ? 'success' : 'secondary' }}">{{ $item->active ? 'Active' : 'Inactive' }}</span></td><td class="text-nowrap"><a class="btn btn-sm btn-outline-info" href="{{ route('items.show', $item) }}">View</a> @if($canManage)<a class="btn btn-sm btn-outline-primary" href="{{ route('items.edit', $item) }}">Edit</a>@endif</td></tr>
        @empty
        <tr><td colspan="6" class="text-center p-5 text-muted">{{ request()->hasAny(['search', 'status', 'category_id']) ? 'No items match these filters.' : 'No items yet. Create categories and units, then add your first item.' }} @if($canManage)<a href="{{ route('items.create') }}">Add Item</a>@endif</td></tr>
        @endforelse</tbody>
    </table></div>
    @if($items->hasPages())<div class="card-footer">{{ $items->links() }}</div>@endif
</div>
@endsection
