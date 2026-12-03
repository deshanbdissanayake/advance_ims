@extends('layouts.admin')
@php
    $editing = $item->exists;
    $title = $editing ? 'Edit Item' : 'Add Item';
@endphp
@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route('items.index') }}">Items</a></li><li class="breadcrumb-item active">{{ $title }}</li>
@endsection
@section('content')
@include('admin.item-masters._messages')
@if(!$categories->where('active', true)->count() || !$units->where('active', true)->count())
<div class="alert alert-info">Create an active category and a unit before adding an active item.
    @if(Auth::user()->hasAnyPermission(['manage-item-categories', 'full-access']))<a class="alert-link" href="{{ route('item-categories.create') }}">Add category</a>.@endif
    @if(Auth::user()->hasAnyPermission(['manage-units', 'full-access']))<a class="alert-link" href="{{ route('units.create') }}">Add unit</a>.@endif
</div>
@endif
<form method="POST" action="{{ $editing ? route('items.update', $item) : route('items.store') }}" id="itemMasterForm">
    @csrf @if($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">Item details</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-4"><label for="item_code">Item code <span class="text-danger">*</span></label><input id="item_code" name="item_code" class="form-control @error('item_code') is-invalid @enderror" value="{{ old('item_code', $item->item_code) }}" maxlength="100" placeholder="e.g. PEN-BLUE" required></div>
                <div class="form-group col-md-8"><label for="name">Item name <span class="text-danger">*</span></label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name ?? $item->description) }}" maxlength="255" placeholder="e.g. Blue ballpoint pen" required></div>
                <div class="form-group col-md-4"><label for="category_id">Category <span class="text-danger">*</span></label><select id="category_id" name="category_id" class="form-control searchable-master-select" data-placeholder="Search category by code or name" required><option value="">Select category</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) old('category_id', $item->category_id) === (string) $category->id)>{{ $category->code }} — {{ $category->name }}{{ $category->active ? '' : ' (inactive)' }}</option>@endforeach</select></div>
                <div class="form-group col-md-4"><label for="base_unit_id">Unit <span class="text-danger">*</span></label><select id="base_unit_id" name="base_unit_id" class="form-control searchable-master-select" data-placeholder="Search unit by code or name" required><option value="">Select unit</option>@foreach($units as $unit)<option value="{{ $unit->id }}" @selected((string) old('base_unit_id', $item->base_unit_id) === (string) $unit->id)>{{ $unit->code }} — {{ $unit->name }}{{ $unit->active ? '' : ' (inactive)' }}</option>@endforeach</select><small class="text-muted">Manage conversion rates in Item Masters → Units.</small></div>
                <div class="form-group col-md-4"><label for="active">Status</label><select id="active" name="active" class="form-control"><option value="1" @selected(old('active', $item->active))>Active</option><option value="0" @selected(!old('active', $item->active))>Inactive</option></select></div>
            </div>
            <div class="form-group mb-0"><label for="notes">Description</label><textarea id="notes" name="notes" class="form-control" rows="3" maxlength="10000" placeholder="Optional item description or specifications">{{ old('notes', $item->notes) }}</textarea></div>
        </div>
    </div>
    <button class="btn btn-primary"><i class="fas fa-save mr-1"></i>{{ $editing ? 'Save Changes' : 'Create Item' }}</button>
    <a class="btn btn-default" href="{{ $editing ? route('items.show', $item) : route('items.index') }}">Cancel</a>
</form>
@endsection
@include('admin.item-masters._searchable-selects')
