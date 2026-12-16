@extends('layouts.admin')

@section('title', 'Edit Vendor')
@section('page-title', 'Edit Vendor')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('vendors.index') }}">Vendors</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Edit Vendor Information</h3>
            </div>
            <form action="{{ route('vendors.update', $vendor->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    @php
                        $selectedTaxClassIds = $vendor->taxClasses->pluck('id')->toArray();
                    @endphp
                    <div class="form-group">
                        <label for="code">Vendor Code <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('code') is-invalid @enderror"
                               id="code" name="code" value="{{ old('code', $vendor->code) }}" required
                               placeholder="e.g., VEN-001">
                        @error('code')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Vendor Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               id="name" name="name" value="{{ old('name', $vendor->name) }}" required
                               placeholder="Enter vendor name">
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="4"
                                  placeholder="Brief description of the vendor">{{ old('description', $vendor->description) }}</textarea>
                        @error('description')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                            <option value="active" {{ old('status', $vendor->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $vendor->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Assign Tax Classes</label>
                        @error('tax_classes')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        @error('tax_classes.*')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="row">
                            @forelse($taxClasses as $taxClass)
                                <div class="col-md-6 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="tax_classes[]"
                                               value="{{ $taxClass->id }}" id="tax_class{{ $taxClass->id }}"
                                               {{ in_array($taxClass->id, old('tax_classes', $selectedTaxClassIds ?? [])) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="tax_class{{ $taxClass->id }}">
                                            {{ $taxClass->name }}
                                            <span class="badge badge-secondary">
                                                {{ $taxClass->type == 'percentage' ? number_format((float) $taxClass->amount, 2) . '%' : number_format((float) $taxClass->amount, 2) }}
                                            </span>
                                            @if($taxClass->status == 'inactive')
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </label>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted">No tax classes available. <a href="{{ route('tax-classes.create') }}">Create one</a></p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Vendor
                    </button>
                    <a href="{{ route('vendors.index') }}" class="btn btn-danger">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
