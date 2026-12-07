@extends('layouts.admin')
@section('title', $location->exists ? 'Edit Location' : 'Add Location')
@section('page-title', $location->exists ? 'Edit Location' : 'Add Location')
@section('content')
@include('admin.item-masters._messages')
<div class="row"><div class="col-lg-8"><form method="POST" action="{{ $location->exists ? route('locations.update', $location) : route('locations.store') }}">
    @csrf @if($location->exists) @method('PUT') @endif
    <div class="card"><div class="card-header"><h3 class="card-title">Location details</h3></div><div class="card-body">
        <div class="row"><div class="form-group col-md-4"><label for="code">Code *</label><input id="code" name="code" class="form-control" value="{{ old('code', $location->code) }}" maxlength="50" required placeholder="STORE-02"></div><div class="form-group col-md-8"><label for="name">Name *</label><input id="name" name="name" class="form-control" value="{{ old('name', $location->name) }}" maxlength="255" required></div></div>
        <div class="row"><div class="form-group col-md-6"><label for="type">Type *</label><select id="type" name="type" class="form-control">@foreach(['main'=>'Main store', 'store'=>'Store', 'used'=>'Used items'] as $value=>$label)<option value="{{ $value }}" @selected(old('type', $location->type)===$value)>{{ $label }}</option>@endforeach</select><small class="text-muted">One main store; add as many other stores or used-item locations as needed.</small></div><div class="form-group col-md-6"><label for="active">Status</label><select id="active" name="active" class="form-control"><option value="1" @selected(old('active', $location->active))>Active</option><option value="0" @selected(!old('active', $location->active))>Inactive</option></select></div></div>
        <div class="form-group"><label for="description">Description</label><textarea id="description" name="description" class="form-control" rows="3" maxlength="5000">{{ old('description', $location->description) }}</textarea></div>
    </div><div class="card-footer"><button class="btn btn-primary">Save Location</button> <a class="btn btn-default" href="{{ route('locations.index') }}">Cancel</a></div></div>
</form></div></div>
@endsection
