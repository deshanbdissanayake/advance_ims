@extends('layouts.admin')
@section('title', 'Locations')
@section('page-title', 'Stock Locations')
@section('content')
@include('admin.item-masters._messages')
@php($canManage = Auth::user()->hasAnyPermission(['manage-locations', 'full-access']))
<div class="card">
    <div class="card-header d-flex align-items-center"><h3 class="card-title">Main store, additional stores &amp; used items</h3>@if($canManage)<a class="btn btn-primary btn-sm ml-auto" href="{{ route('locations.create') }}"><i class="fas fa-plus mr-1"></i>Add Location</a>@endif</div>
    <div class="card-body border-bottom"><form method="GET" class="row align-items-end">
        <div class="form-group col-md-4 mb-md-0"><label for="search">Search</label><input id="search" name="search" class="form-control" value="{{ request('search') }}" placeholder="Code or name"></div>
        <div class="form-group col-md-3 mb-md-0"><label for="type">Type</label><select id="type" name="type" class="form-control"><option value="">All types</option>@foreach(['main'=>'Main store', 'store'=>'Store', 'used'=>'Used items'] as $value=>$label)<option value="{{ $value }}" @selected(request('type')===$value)>{{ $label }}</option>@endforeach</select></div>
        <div class="form-group col-md-2 mb-md-0"><label for="status">Status</label><select id="status" name="status" class="form-control"><option value="">All</option><option value="1" @selected(request('status')==='1')>Active</option><option value="0" @selected(request('status')==='0')>Inactive</option></select></div>
        <div class="col-md-3"><button class="btn btn-primary">Filter</button> <a class="btn btn-default" href="{{ route('locations.index') }}">Reset</a></div>
    </form></div>
    <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Code</th><th>Name</th><th>Type</th><th>Description</th><th>Status</th>@if($canManage)<th></th>@endif</tr></thead><tbody>
        @forelse($locations as $location)<tr><td><strong>{{ $location->code }}</strong></td><td>{{ $location->name }}</td><td>{{ ['main'=>'Main store','store'=>'Store','used'=>'Used items'][$location->type] }}</td><td>{{ Str::limit($location->description, 80) ?: '—' }}</td><td><span class="badge badge-{{ $location->active ? 'success' : 'secondary' }}">{{ $location->active ? 'Active' : 'Inactive' }}</span></td>@if($canManage)<td><a class="btn btn-sm btn-outline-primary" href="{{ route('locations.edit', $location) }}">Edit</a></td>@endif</tr>
        @empty<tr><td colspan="6" class="text-center text-muted p-4">No locations match these filters.</td></tr>@endforelse
    </tbody></table></div>
    @if($locations->hasPages())<div class="card-footer">{{ $locations->links() }}</div>@endif
</div>
@endsection
