@extends('layouts.admin')
@section('title', 'Process Return')
@section('page-title', 'Process Return')
@section('content')
<form action="{{ route('admin.returns.approve-items.store', $return) }}" method="POST">
    @csrf
    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @foreach($return->items->where('approve_status', 'pending') as $index => $item)
    <div class="card">
        <div class="card-header"><h3 class="card-title">{{ $item->item_code }} — {{ $item->item_name }} ({{ $item->quantity }} {{ $item->unit }})</h3></div>
        <div class="card-body">
            <input type="hidden" name="items[{{ $index }}][return_item_id]" value="{{ $item->id }}">
            <div class="row">
                <div class="form-group col-md-3"><label>Return type</label><select class="form-control" name="items[{{ $index }}][return_type]">
                    <option value="same" @selected(old('items.'.$index.'.return_type', $item->return_type) === 'same')>Same item</option>
                    <option value="used" @selected(old('items.'.$index.'.return_type', $item->return_type) === 'used')>Used item</option>
                </select></div>
                <div class="form-group col-md-3"><label>Item code</label><input class="form-control" name="items[{{ $index }}][item_code]" value="{{ old('items.'.$index.'.item_code', $item->item_code) }}" required></div>
                <div class="form-group col-md-3"><label>Location</label><input class="form-control" name="items[{{ $index }}][location_code]" value="{{ old('items.'.$index.'.location_code', $item->location_code) }}" required></div>
                <div class="form-group col-md-3"><label>Unit price</label><input type="number" class="form-control" min="0" step="0.0001" name="items[{{ $index }}][unit_price]" value="{{ old('items.'.$index.'.unit_price', $item->issuedItem?->unit_price ?? 0) }}" required></div>
                <div class="form-group col-md-3"><label>GRN quantity</label><input type="number" class="form-control" min="0" max="{{ $item->quantity }}" step="0.0001" name="items[{{ $index }}][grn_quantity]" value="{{ old('items.'.$index.'.grn_quantity', $item->quantity) }}" required></div>
                <div class="form-group col-md-3"><label>Scrap quantity</label><input type="number" class="form-control" min="0" max="{{ $item->quantity }}" step="0.0001" name="items[{{ $index }}][scrap_quantity]" value="{{ old('items.'.$index.'.scrap_quantity', 0) }}" required></div>
                <div class="form-group col-md-6"><label>Admin note / rejection reason</label><input class="form-control" name="items[{{ $index }}][admin_note]" value="{{ old('items.'.$index.'.admin_note') }}"></div>
            </div>
            <label><input type="checkbox" name="items[{{ $index }}][reject]" value="1" @checked(old('items.'.$index.'.reject'))> Reject this item (provide a reason)</label>
            <p class="text-muted mb-0">GRN and scrap quantities must add up to the returned quantity.</p>
        </div>
    </div>
    @endforeach
    <button class="btn btn-primary">Process Return</button>
    <a class="btn btn-secondary" href="{{ route('admin.returns.show', $return) }}">Cancel</a>
</form>
@endsection
