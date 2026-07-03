{{-- Extend the create view --}}
@extends('admin.flashsales.create')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

<!-- Before closing body -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
  $('.select2-multiple').select2({
    theme: 'bootstrap-5',
    placeholder: 'Search and select locations',
    allowClear: true,
    width: '100%',
    closeOnSelect: false // Keep dropdown open after selection
  });
});
</script>
@section('content')
    @include('admin.flashsales.form', [
        'action' => route('admin.flashsales.update', $flashsale),
        'method' => 'PUT',
        'flashsale' => $flashsale,
        'levels' => $flashsale->levels,
        'companyList' => $companyList,  // Add this
        'areas' => $areas               // Add this
    ])
@endsection