@extends('layouts.admin')

@section('title', 'Tax Class Details')
@section('page-title', 'Tax Class Details')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item"><a href="{{ route('tax-classes.index') }}">Tax Classes</a></li>
    <li class="breadcrumb-item active">Details</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header" style="background-color: rgb(192, 189, 189)">
                <h3 class="card-title">Tax Class Information</h3>
                <div class="card-tools">
                    <a href="{{ route('tax-classes.edit', $taxClass->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><strong>ID:</strong></div>
                    <div class="col-md-9">{{ $taxClass->id }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Name:</strong></div>
                    <div class="col-md-9">{{ $taxClass->name }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Description:</strong></div>
                    <div class="col-md-9">{{ $taxClass->description ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Amount:</strong></div>
                    <div class="col-md-9">{{ number_format((float) $taxClass->amount, 2) }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Type:</strong></div>
                    <div class="col-md-9">{{ ucfirst($taxClass->type) }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Status:</strong></div>
                    <div class="col-md-9">
                        @if($taxClass->status == 'active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-danger">Inactive</span>
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Created At:</strong></div>
                    <div class="col-md-9">{{ $taxClass->created_at ? $taxClass->created_at->format('Y-m-d H:i:s') : '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-3"><strong>Updated At:</strong></div>
                    <div class="col-md-9">{{ $taxClass->updated_at ? $taxClass->updated_at->format('Y-m-d H:i:s') : '-' }}</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header" style="background-color: rgb(192, 189, 189)">
                <h3 class="card-title">Assigned Vendors ({{ $taxClass->vendors->count() }})</h3>
            </div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vendor Code</th>
                            <th>Vendor Name</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taxClass->vendors as $vendor)
                            <tr>
                                <td>{{ $vendor->id }}</td>
                                <td><span class="badge badge-secondary">{{ $vendor->code }}</span></td>
                                <td><strong>{{ $vendor->name }}</strong></td>
                                <td>
                                    @if($vendor->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vendors.show', $vendor->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center">No vendors assigned to this tax class</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-end"
             style="position: sticky; bottom: 0; background: white; z-index: 10;">
            <a href="{{ route('tax-classes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>
</div>
@endsection
