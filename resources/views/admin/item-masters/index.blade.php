@extends('layouts.admin')
@php
    $isUnit = $type === 'units';
    $title = $isUnit ? 'Units' : 'Item Categories';
    $singular = $isUnit ? 'Unit' : 'Category';
    $route = $isUnit ? 'units' : 'item-categories';
    $canManage = Auth::user()->hasAnyPermission([$isUnit ? 'manage-units' : 'manage-item-categories', 'full-access']);
@endphp
@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item">Item Masters</li><li class="breadcrumb-item active">{{ $title }}</li>
@endsection
@section('content')
@include('admin.item-masters._messages')
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h3 class="card-title">{{ $isUnit ? 'Units of measure' : 'Organize your items' }}</h3>
        @if($canManage)<a href="{{ route($route.'.create') }}" class="btn btn-primary btn-sm ml-auto"><i class="fas fa-plus mr-1"></i>Add {{ $singular }}</a>@endif
    </div>
    <div class="card-body border-bottom">
        <p class="text-muted">{{ $isUnit ? 'Create units and define their conversion rates, such as 1 PACK = 12 PCS or 1000 M = 1 KM.' : 'Create categories to keep your item catalogue organized.' }}</p>
        <form method="GET" action="{{ route($route.'.index') }}" class="row align-items-end">
            <div class="form-group col-md-6 mb-md-0"><label for="search">Search</label><input id="search" name="search" class="form-control" placeholder="Code or name" value="{{ request('search') }}"></div>
            <div class="form-group col-md-3 mb-md-0"><label for="status">Status</label><select id="status" name="status" class="form-control"><option value="">All statuses</option><option value="1" @selected(request('status') === '1')>Active</option><option value="0" @selected(request('status') === '0')>Inactive</option></select></div>
            <div class="col-md-3"><button class="btn btn-primary">Filter</button> <a href="{{ route($route.'.index') }}" class="btn btn-default">Reset</a></div>
        </form>
    </div>
    <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Code</th><th>Name</th><th>{{ $isUnit ? 'Fractional quantities' : 'Description' }}</th>@if($isUnit)<th>Conversion</th>@endif<th>Items</th><th>Status</th>@if($canManage)<th>Action</th>@endif</tr></thead>
        <tbody>
        @forelse($records as $record)
            <tr><td><strong>{{ $record->code }}</strong></td><td>{{ $record->name }}</td><td>{{ $isUnit ? ($record->allows_fractional ? 'Allowed' : 'Whole quantities only') : (Str::limit($record->description, 100) ?: '—') }}</td>@if($isUnit)<td>{{ $record->conversion_label ?? '—' }}</td>@endif<td>{{ $isUnit ? $record->base_items_count : $record->items_count }}</td><td><span class="badge badge-{{ $record->active ? 'success' : 'secondary' }}">{{ $record->active ? 'Active' : 'Inactive' }}</span></td>@if($canManage)<td><a class="btn btn-sm btn-outline-primary" href="{{ route($route.'.edit', $record) }}">Edit</a></td>@endif</tr>
        @empty
            <tr><td colspan="{{ ($canManage ? 6 : 5) + ($isUnit ? 1 : 0) }}" class="text-center p-5 text-muted">{{ request()->filled('search') || request()->filled('status') ? 'No matching records. Try different filters.' : 'No '.strtolower($title).' yet.' }} @if($canManage)<a href="{{ route($route.'.create') }}">Add {{ strtolower($singular) }}</a>.@endif</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @if($records->hasPages())<div class="card-footer">{{ $records->links() }}</div>@endif
</div>
@endsection
