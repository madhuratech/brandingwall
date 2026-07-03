<!-- pickup_point_master/index.blade.php -->

@extends('admin.layouts.layout')
@section('content')
@section('title', 'Pickup Points')

<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4 border-bottom-primary">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Pickup Points</h6>
                    <div class="dropdown no-arrow">
                        <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX . '.pickup_point_master.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-plus-circle fa-sm text-white-50"></i> Add Pickup Point
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    {!! $dataTable->table() !!}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
{!! $dataTable->scripts() !!}
@endpush
<script>
    $(document).on('click', '.table_action_delete', function() {
        var route = $(this).data('route'); // Get route for delete
        var row = $(this).closest('tr');  // Get the row element to be deleted

        // Confirmation dialog
        if (confirm('Are you sure you want to delete this pickup point?')) {
            // Make AJAX call to delete the row
            $.ajax({
                url: route,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        // On successful deletion, remove the row and reload the page
                        row.remove();
                        location.reload(); // Reload the page
                    } else {
                        alert('Error deleting the pickup point.');
                    }
                },
                error: function() {
                    alert('An error occurred while deleting the pickup point.');
                }
            });
        }
    });
</script>


