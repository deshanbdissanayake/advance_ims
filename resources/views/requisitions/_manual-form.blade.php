@php
    $editing = isset($requisition);
    $rows = old('requisition_items', $editing ? $requisition->items->toArray() : [[]]);
    if (!$rows) $rows = [[]];
@endphp
<form method="POST" action="{{ $editing ? route('requisitions.update', $requisition) : route('requisitions.store') }}" id="manualRequisitionForm">
    @csrf
    @if($editing) @method('PUT') @endif
    @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    <div class="card"><div class="card-body">
        <div class="row">
            <div class="form-group col-md-4"><label>Department</label><select class="form-control" name="department_id" id="department_id" required>
                <option value="">Select Department</option>
                @foreach($departments as $department)<option value="{{ $department->id }}" @selected((string) old('department_id', $requisition->department_id ?? '') === (string) $department->id)>{{ $department->name }}</option>@endforeach
            </select></div>
            <div class="form-group col-md-4"><label>Sub-Department</label><select class="form-control" name="sub_department_id" id="sub_department_id"><option value="">Select Sub-Department</option></select></div>
            <div class="form-group col-md-4"><label>Division</label><select class="form-control" name="division_id" id="division_id"><option value="">Select Division</option></select></div>
        </div>
        <div class="form-group"><label>Notes</label><textarea class="form-control" name="notes">{{ old('notes', $requisition->notes ?? '') }}</textarea></div>
    </div></div>
    <div class="card"><div class="card-header"><h3 class="card-title">Requested Items</h3></div><div class="card-body">
        <p>Enter item details and the required location.</p>
        <div class="table-responsive"><table class="table table-bordered"><thead><tr><th>Code</th><th>Name</th><th>Category</th><th>Unit</th><th>Location</th><th>Quantity</th><th>Specifications</th>@unless($editing)<th>Request PO</th>@endunless<th></th></tr></thead>
            <tbody id="manualItems">
            @foreach($rows as $index => $row)
                <tr>
                    @foreach(['item_code', 'item_name', 'item_category', 'unit', 'location_code', 'quantity', 'specifications'] as $field)
                    <td><input class="form-control form-control-sm" name="requisition_items[{{ $index }}][{{ $field }}]" value="{{ $row[$field] ?? ($field === 'quantity' ? 1 : '') }}" @if(in_array($field, ['item_code', 'item_name', 'location_code', 'quantity'])) required @endif @if($field === 'quantity') type="number" min="0.0001" step="0.0001" @endif></td>
                    @endforeach
                    @unless($editing)<td><input type="checkbox" class="request-po" aria-label="Request purchase order"></td>@endunless
                    <td><button type="button" class="btn btn-sm btn-danger remove-item">Remove</button></td>
                </tr>
            @endforeach
            </tbody>
        </table></div>
        <button type="button" id="addManualItem" class="btn btn-success">Add Item</button>
    </div></div>
    <button class="btn btn-primary">{{ $editing ? 'Save Changes' : 'Create Requisition' }}</button>
    <a class="btn btn-secondary" href="{{ route('requisitions.index') }}">Cancel</a>
</form>
@push('scripts')
<script>
(() => {
    const tbody = document.getElementById('manualItems');
    let nextIndex = {{ max(array_keys($rows)) + 1 }};
    document.getElementById('addManualItem').addEventListener('click', () => {
        const row = tbody.rows[0].cloneNode(true);
        row.querySelectorAll('input').forEach(input => {
            input.name = input.name.replace(/requisition_items\[\d+\]/, `requisition_items[${nextIndex}]`);
            input.value = input.name.endsWith('[quantity]') ? '1' : '';
            if (input.type === 'checkbox') input.checked = false;
        });
        nextIndex++;
        tbody.append(row);
    });
    tbody.addEventListener('click', event => {
        if (event.target.classList.contains('remove-item') && tbody.rows.length > 1) event.target.closest('tr').remove();
    });
    document.getElementById('manualRequisitionForm').addEventListener('submit', function() {
        this.querySelectorAll('.po-data').forEach(input => input.remove());
        [...tbody.rows].forEach((row, index) => {
            if (!row.querySelector('.request-po')?.checked) return;
            row.querySelectorAll('input[name]').forEach(source => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.className = 'po-data';
                input.name = source.name.replace(/requisition_items\[\d+\]/, `purchase_order_items[${index}]`);
                input.value = source.value;
                this.append(input);
            });
        });
    });
    const department = document.getElementById('department_id');
    const subDepartment = document.getElementById('sub_department_id');
    const division = document.getElementById('division_id');
    const selectedSub = @json((string) old('sub_department_id', $requisition->sub_department_id ?? ''));
    const selectedDivision = @json((string) old('division_id', $requisition->division_id ?? ''));
    async function populate(select, url, selected) {
        select.length = 1;
        if (!url) return;
        try {
            const response = await fetch(url, {headers: {'Accept': 'application/json'}});
            if (!response.ok) throw new Error('Unable to load options');
            const rows = await response.json();
            rows.forEach(row => select.add(new Option(row.name, row.id, false, String(row.id) === selected)));
        } catch (error) { alert(error.message); }
    }
    async function loadDivisions(selected = '') {
        await populate(division, subDepartment.value ? `/api/sub-departments/${subDepartment.value}/divisions` : null, selected);
    }
    async function loadSubDepartments(selected = '') {
        await populate(subDepartment, department.value ? `/api/departments/${department.value}/sub-departments` : null, selected);
        await loadDivisions(selected === selectedSub ? selectedDivision : '');
    }
    department.addEventListener('change', () => loadSubDepartments());
    subDepartment.addEventListener('change', () => loadDivisions());
    if (department.value) loadSubDepartments(selectedSub);
})();
</script>
@endpush
