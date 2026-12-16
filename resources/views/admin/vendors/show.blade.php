@extends('layouts.admin')

@section('title', 'Vendor Details')
@section('page-title', 'Vendor Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('vendors.index') }}">Vendors</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background-color: rgb(192, 189, 189)">
                <h3 class="card-title">Vendor Information</h3>
                <div class="card-tools">
                    <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><strong>ID:</strong></div>
                    <div class="col-md-9">{{ $vendor->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Vendor Code:</strong></div>
                    <div class="col-md-9"><span class="badge badge-secondary">{{ $vendor->code }}</span></div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Name:</strong></div>
                    <div class="col-md-9">{{ $vendor->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Description:</strong></div>
                    <div class="col-md-9">{{ $vendor->description ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Status:</strong></div>
                    <div class="col-md-9">
                        @if($vendor->status == 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Created At:</strong></div>
                    <div class="col-md-9">{{ $vendor->created_at ? $vendor->created_at->format('Y-m-d H:i:s') : '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Created By:</strong></div>
                    <div class="col-md-9">{{ $vendor->created_by ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Updated At:</strong></div>
                    <div class="col-md-9">{{ $vendor->updated_at ? $vendor->updated_at->format('Y-m-d H:i:s') : '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Updated By:</strong></div>
                    <div class="col-md-9">{{ $vendor->updated_by ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header" style="background-color: rgb(192, 189, 189)">
                <h3 class="card-title">Assigned Tax Classes ({{ $vendor->taxClasses->count() }})</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tax Class</th>
                            <th>Amount</th>
                            <th>Type</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendor->taxClasses as $taxClass)
                            <tr>
                                <td>{{ $taxClass->id }}</td>
                                <td><strong>{{ $taxClass->name }}</strong></td>
                                <td>{{ number_format((float) $taxClass->amount, 2) }}</td>
                                <td>{{ ucfirst($taxClass->type) }}</td>
                                <td>
                                    @if($taxClass->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No tax classes assigned to this vendor</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end"
             style="position: sticky; bottom: 0; background: white; z-index: 10;">
            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>
@endsection
