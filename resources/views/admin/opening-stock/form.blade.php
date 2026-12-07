@extends('layouts.admin')
@php
    $editing = $opening->exists;
    $openingDate = old('opening_date', $opening->opening_date->format('Y-m-d'));
    $lines = old('lines', $editing ? $opening->lines->toArray() : [[]]);
    if (!$lines) $lines = [[]];
@endphp
@section('title', $editing ? 'Edit Opening Stock' : 'Add Opening Stock')
@section('page-title', $editing ? 'Edit Opening Stock Draft' : 'Add Opening Stock')
@section('content')
@include('admin.item-masters._messages')
@if($items->isEmpty() || $units->isEmpty())<div class="alert alert-warning">Create active items and units in Item Masters before entering opening stock.</div>@endif
<form method="POST" action="{{ $editing ? route('opening-stock.update', $opening) : route('opening-stock.store') }}" id="openingStockForm">
    @csrf @if($editing) @method('PUT') @endif
    <input type="hidden" name="submission_key" value="{{ old('submission_key', $opening->submission_key ?? (string) Str::uuid()) }}">
    <div class="card"><div class="card-header"><h3 class="card-title">{{ $opening->number ?? 'New opening stock document' }}</h3></div><div class="card-body">
        <div class="row"><div class="form-group col-md-4"><label for="opening_date">Opening date *</label><input id="opening_date" name="opening_date" class="form-control" type="date" max="{{ today()->format('Y-m-d') }}" value="{{ $openingDate }}" required></div><div class="form-group col-md-8"><label for="reference">Reference</label><input id="reference" name="reference" class="form-control" maxlength="150" value="{{ old('reference', $opening->reference) }}" placeholder="e.g. Physical stock count"></div></div>
        <div class="form-group mb-0"><label for="notes">Notes</label><textarea id="notes" name="notes" class="form-control" rows="2" maxlength="5000">{{ old('notes', $opening->notes) }}</textarea></div>
    </div></div>
    <div class="card"><div class="card-header d-flex align-items-center"><h3 class="card-title">Stock quantities &amp; cost layers</h3><button type="button" class="btn btn-success btn-sm ml-auto" id="addOpeningLine">Add Line / Cost Layer</button></div>
        <div class="card-body"><p class="mb-1"><strong>Cost is per selected entered unit.</strong> For 2 packs priced at 1,200 per pack, enter quantity 2 and cost 1,200.</p><p class="text-muted mb-0">Use separate lines for the same item/location when costs or original receipt dates differ. FIFO dates must be on or before the opening date. Save a draft to review converted stock quantities and values before posting.</p></div>
        <div class="table-responsive"><table class="table table-bordered mb-0"><thead><tr><th>Item</th><th>Location</th><th>Entered unit</th><th>Quantity</th><th>Cost / entered unit</th><th>FIFO layer date</th><th></th></tr></thead><tbody id="openingLines">@foreach($lines as $index=>$line)@include('admin.opening-stock._line')@endforeach</tbody></table></div>
    </div>
    <button class="btn btn-primary" name="action" value="draft">Save Draft &amp; Review</button> <a class="btn btn-default" href="{{ route('opening-stock.index') }}">Cancel</a>
</form>
<template id="openingLineTemplate">@include('admin.opening-stock._line', ['index'=>'__INDEX__','line'=>[]])</template>
@endsection
@include('admin.item-masters._searchable-selects')
@push('scripts')
<script>
$(function () {
    const body = document.getElementById('openingLines');
    const openingDate = document.getElementById('opening_date');
    let previousDate = openingDate.value;
    let nextIndex = {{ max(array_keys($lines)) + 1 }};
    function hint(row) {
        const selected = row.querySelector('.opening-item').selectedOptions[0];
        row.querySelector('.stock-unit-hint').textContent = selected?.dataset.unitCode ? `Stock unit: ${selected.dataset.unitCode}` : '';
    }
    body.querySelectorAll('tr').forEach(hint);
    $(body).on('change', '.opening-item', function () {
        const row = this.closest('tr');
        const selected = this.selectedOptions[0];
        $(row).find('.opening-unit').val(selected?.dataset.unit || '').trigger('change');
        hint(row);
    });
    document.getElementById('addOpeningLine').addEventListener('click', () => {
        const fragment = document.getElementById('openingLineTemplate').content.cloneNode(true);
        fragment.querySelectorAll('[name]').forEach(input => input.name = input.name.replace('__INDEX__', nextIndex));
        fragment.querySelector('.fifo-date').value = openingDate.value;
        const row = fragment.querySelector('tr');
        nextIndex++;
        body.append(fragment);
        $(row).find('.searchable-master-select').each(function () { $(this).select2({width:'100%',placeholder:$(this).data('placeholder'),allowClear:true,minimumResultsForSearch:0}); });
        hint(row);
    });
    body.addEventListener('click', event => {
        const button = event.target.closest('.remove-opening-line');
        if (!button) return;
        if (body.rows.length <= 1) { alert('At least one opening stock line is required.'); return; }
        const row = button.closest('tr');
        $(row).find('.searchable-master-select').select2('destroy');
        row.remove();
    });
    openingDate.addEventListener('change', () => {
        body.querySelectorAll('.fifo-date').forEach(input => { if (!input.value || input.value === previousDate) input.value = openingDate.value; });
        previousDate = openingDate.value;
    });
});
</script>
@endpush
