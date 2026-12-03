@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
<style>
.select2-container .select2-selection--single { min-height:38px; border-color:#ced4da; }
.select2-container--default .select2-selection--single .select2-selection__rendered { line-height:36px; padding-left:12px; }
.select2-container--default .select2-selection--single .select2-selection__arrow { height:36px; }
</style>
@endpush
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(function () {
    $('.searchable-master-select').each(function () {
        $(this).select2({width: '100%', placeholder: $(this).data('placeholder'), allowClear: true, minimumResultsForSearch: 0});
    });
});
</script>
@endpush
