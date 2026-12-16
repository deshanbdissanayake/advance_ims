@extends('layouts.admin')

@section('title', 'Vendor Management')
@section('page-title', 'Vendor Management')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
    <li class="breadcrumb-item active">Vendors</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Vendors List</h3>
                <div class="card-tools">
                    <a href="{{ route('vendors.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Add New Vendor
                    </a>
                </div>
            </div>

            <div class="card-body">
                <form method="GET" action="{{ route('vendors.index') }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control"
                                   value="{{ request('search') }}" placeholder="Search by vendor code or name">
                        </div>
                        <div class="col-md-3">
                            <select name="status" class="form-control">
                                <option value="">All Statuses</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-info">
                                <i class="fas fa-search"></i> Search
                            </button>
                            <a href="{{ route('vendors.index') }}" class="btn btn-secondary">Clear</a>
                        </div>
                    </div>
                </form>
            </div>

            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vendor Code</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Tax Classes</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td>{{ $vendor->id }}</td>
                                <td><span class="badge badge-secondary">{{ $vendor->code }}</span></td>
                                <td><strong>{{ $vendor->name }}</strong></td>
                                <td>{{ \Illuminate\Support\Str::limit($vendor->description, 50) ?? '-' }}</td>
                                <td><span class="badge badge-info">{{ $vendor->tax_classes_count }}</span></td>
                                <td>
                                    @if($vendor->status == 'active')
                                        <span class="badge badge-success">Active</span>
                                    @else
                                        <span class="badge badge-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('vendors.show', $vendor->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('vendors.edit', $vendor->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('vendors.destroy', $vendor->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Are you sure you want to delete this vendor?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No vendors found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer clearfix">
                {{ $vendors->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
