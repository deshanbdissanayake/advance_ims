@extends('layouts.admin')
@php
    $isUnit = $type === 'units';
    $singular = $isUnit ? 'Unit' : 'Category';
    $route = $isUnit ? 'units' : 'item-categories';
    $editing = $record->exists;
    $title = ($editing ? 'Edit ' : 'Add ').$singular;
@endphp
@section('title', $title)
@section('page-title', $title)
@section('breadcrumb')
<li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li><li class="breadcrumb-item"><a href="{{ route($route.'.index') }}">{{ $isUnit ? 'Units' : 'Categories' }}</a></li><li class="breadcrumb-item active">{{ $title }}</li>
@endsection
@section('content')
@include('admin.item-masters._messages')
<div class="row"><div class="col-lg-8">
<form action="{{ $editing ? route($route.'.update', $record) : route($route.'.store') }}" method="POST">
    @csrf @if($editing) @method('PUT') @endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">{{ $singular }} details</h3></div>
        <div class="card-body">
            <div class="row">
                <div class="form-group col-md-4"><label for="code">Code <span class="text-danger">*</span></label><input id="code" class="form-control @error('code') is-invalid @enderror" name="code" value="{{ old('code', $record->code) }}" maxlength="{{ $isUnit ? 30 : 50 }}" placeholder="{{ $isUnit ? 'PCS' : 'STATIONERY' }}" required><small class="text-muted">Unique code; saved in uppercase.</small></div>
                <div class="form-group col-md-8"><label for="name">Name <span class="text-danger">*</span></label><input id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $record->name) }}" maxlength="255" placeholder="{{ $isUnit ? 'Piece' : 'Stationery' }}" required></div>
            </div>
            @if($isUnit)
            <div class="form-group"><label for="allows_fractional">Quantity type</label><select id="allows_fractional" name="allows_fractional" class="form-control"><option value="0" @selected(!old('allows_fractional', $record->allows_fractional))>Whole quantities only (e.g. 1 piece, 2 packs)</option><option value="1" @selected(old('allows_fractional', $record->allows_fractional))>Fractional quantities allowed (e.g. 0.5 kg, 1.25 metres)</option></select></div>
            <hr>
            <h5>Unit conversion</h5>
            <p class="text-muted">Define any equivalent quantities, such as 1 PACK = 12 PCS or 1000 M = 1 KM. Leave the other unit empty if no conversion is needed.</p>
            <div class="form-group"><label for="conversion_unit_id">Converts to</label><select id="conversion_unit_id" name="conversion_unit_id" class="form-control searchable-master-select" data-placeholder="Search another unit by code or name"><option value="">No conversion</option>@foreach($units as $unit)<option value="{{ $unit->id }}" data-code="{{ $unit->code }}" @selected((string) old('conversion_unit_id', $record->conversion_unit_id) === (string) $unit->id)>{{ $unit->code }} — {{ $unit->name }}{{ $unit->active ? '' : ' (inactive)' }}</option>@endforeach</select></div>
            <div class="row">
                <div class="form-group col-md-6"><label for="conversion_quantity">Quantity of this unit</label><input id="conversion_quantity" name="conversion_quantity" class="form-control" type="number" min="0.000001" max="999999999999.999999" step="0.000001" value="{{ old('conversion_quantity', $record->conversion_quantity ?? 1) }}"></div>
                <div class="form-group col-md-6"><label for="converted_quantity">Equivalent quantity of the other unit</label><input id="converted_quantity" name="converted_quantity" class="form-control" type="number" min="0.000001" max="999999999999.999999" step="0.000001" value="{{ old('converted_quantity', $record->converted_quantity ?? 1) }}"></div>
            </div>
            <div class="alert alert-light border" id="unitConversionPreview" aria-live="polite">No conversion defined.</div>
            @else
            <div class="form-group"><label for="description">Description</label><textarea id="description" class="form-control" name="description" rows="3" maxlength="5000">{{ old('description', $record->description) }}</textarea></div>
            @endif
            <div class="form-group mb-0"><label for="active">Status</label><select id="active" name="active" class="form-control"><option value="1" @selected(old('active', $record->active))>Active</option><option value="0" @selected(!old('active', $record->active))>Inactive</option></select><small class="text-muted">Deactivate unused records instead of deleting them. Records used by active items must remain active.</small></div>
        </div>
        <div class="card-footer"><button class="btn btn-primary"><i class="fas fa-save mr-1"></i>{{ $editing ? 'Save Changes' : 'Create '.$singular }}</button> <a class="btn btn-default" href="{{ route($route.'.index') }}">Cancel</a></div>
    </div>
</form>
</div></div>
@endsection
@if($isUnit)
@include('admin.item-masters._searchable-selects')
@push('scripts')
<script>
$(function () {
    function previewConversion() {
        const target = document.getElementById('conversion_unit_id');
        const enabled = !!target.value;
        const from = document.getElementById('conversion_quantity');
        const to = document.getElementById('converted_quantity');
        from.disabled = to.disabled = !enabled;
        from.required = to.required = enabled;
        const code = document.getElementById('code').value.trim().toUpperCase() || 'THIS UNIT';
        const targetCode = enabled ? target.selectedOptions[0].dataset.code : '';
        document.getElementById('unitConversionPreview').textContent = enabled ? `${from.value || '?'} ${code} = ${to.value || '?'} ${targetCode}` : 'No conversion defined.';
    }
    $('#code, #conversion_unit_id, #conversion_quantity, #converted_quantity').on('input change', previewConversion);
    previewConversion();
});
</script>
@endpush
@endif
