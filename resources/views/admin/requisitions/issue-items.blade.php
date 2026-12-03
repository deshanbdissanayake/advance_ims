@extends('layouts.admin')
@section('title', 'Issue Items')
@section('page-title', 'Issue Items')
@section('content')
<form action="{{ route('admin.requisitions.issue-items.store', $requisition) }}" method="POST" id="issueItemsForm">
    @csrf
    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <div class="card">
        <div class="card-header"><h3 class="card-title">{{ $requisition->requisition_number }}</h3></div>
        <div class="card-body">
            <p>Enter the quantity, location, and unit price for each item being issued.</p>
            <div class="table-responsive"><table class="table table-bordered">
                <thead><tr><th>Item</th><th>Remaining</th><th>Location</th><th>Issue quantity</th><th>Unit price</th><th>Notes</th></tr></thead>
                <tbody>
                @foreach($requisition->items as $index => $item)
                    @php($remaining = max(0, $item->quantity - $item->issuedItems->where('status', 'active')->sum('issued_quantity')))
                    @if($remaining > 0)
                    <tr>
                        <td>{{ $item->item_code }} — {{ $item->item_name }}<input type="hidden" name="items[{{ $index }}][locations][0][requisition_item_id]" value="{{ $item->id }}"><button type="button" class="btn btn-sm btn-outline-secondary split-location">Split location</button></td>
                        <td>{{ $remaining }} {{ $item->unit }}</td>
                        <td><input class="form-control" name="items[{{ $index }}][locations][0][location_code]" value="{{ old('items.'.$index.'.locations.0.location_code', $item->location_code) }}" required></td>
                        <td><input class="form-control issue-quantity" type="number" min="0" max="{{ $remaining }}" step="0.0001" name="items[{{ $index }}][locations][0][issued_quantity]" value="{{ old('items.'.$index.'.locations.0.issued_quantity', 0) }}"></td>
                        <td><input class="form-control" type="number" min="0" step="0.0001" name="items[{{ $index }}][locations][0][unit_price]" value="{{ old('items.'.$index.'.locations.0.unit_price', 0) }}" required></td>
                        <td><input class="form-control" name="items[{{ $index }}][locations][0][notes]" value="{{ old('items.'.$index.'.locations.0.notes') }}"></td>
                    </tr>
                    @endif
                @endforeach
                </tbody>
            </table></div>
            <button class="btn btn-primary" type="submit">Issue Items</button>
            <a class="btn btn-secondary" href="{{ route('admin.requisitions.show', $requisition) }}">Cancel</a>
        </div>
    </div>
</form>
@endsection
@push('scripts')
<script>
let nextIssueRow = {{ $requisition->items->count() }};
document.getElementById('issueItemsForm').addEventListener('click', function(event) {
    if (!event.target.classList.contains('split-location')) return;
    const row = event.target.closest('tr').cloneNode(true);
    row.querySelectorAll('input').forEach(input => {
        input.name = input.name.replace(/items\[\d+\]/, `items[${nextIssueRow}]`);
        if (input.name.endsWith('[issued_quantity]')) input.value = 0;
        if (input.name.endsWith('[location_code]') || input.name.endsWith('[notes]')) input.value = '';
    });
    nextIssueRow++;
    this.querySelector('tbody').append(row);
});
document.getElementById('issueItemsForm').addEventListener('submit', function(event) {
    const rows = [...this.querySelectorAll('tbody tr')];
    if (!rows.some(row => Number(row.querySelector('.issue-quantity').value) > 0)) {
        event.preventDefault();
        alert('Enter a quantity for at least one item.');
        return;
    }
    rows.forEach(row => {
        if (Number(row.querySelector('.issue-quantity').value) <= 0) row.querySelectorAll('input').forEach(input => input.disabled = true);
    });
});
</script>
@endpush
