
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Customer Management'); ?>
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Customer List</h6>      
                    <div class="dropdown" id="toggle-status" style="display: none;">
                        <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownStatusButton" data-action="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.'.customer.status')); ?>" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Update Status
                        </button>
                        <div class="dropdown-menu animated--fade-in" aria-labelledby="dropdownStatusButton">
                            <a class="dropdown-item" href="javascript:" data-status="<?php echo e(ITEM_STATUS_ACTIVE); ?>">Active</a>
                            <a class="dropdown-item" href="javascript:" data-status="<?php echo e(ITEM_STATUS_INACTIVE); ?>">Inactive</a>
                        </div>
                    </div>                
                </div>
                <!-- Card Body -->
                <div class="card-body">
                    <div class="table-responsive">
                    <a  class="btn btn-primary "  href = "<?php echo e(URL::to('admin/customer/create')); ?>"
                    style = "float:right;margin-right: 23px;margin-top: 10px;">ADD</a></br></br>
                        <?php echo $dataTable->table(); ?>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.0.1/css/buttons.dataTables.min.css">
<!--<script src="https://cdn.datatables.net/buttons/2.0.1/js/dataTables.buttons.min.js"></script>-->
<!--<script src="<?php echo e(asset('vendor/datatables/buttons.server-side.js')); ?>"></script>-->
<?php echo $dataTable->scripts(); ?>

<script>
$(document).ready(function() {
    $('#admin-customer_datatable-table').on('click', '.table_action_delete', function(e) {
        e.stopPropagation();

        var route = $(this).data('route');
        var btn = $(this);
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i>');

        $.confirm({
            icon: 'fa fa-trash',
            theme: 'material',
            title: 'Delete User',
            content: 'Are you sure you want to delete this Brand?<br><br><strong>This action cannot be undone.</strong>',
            closeIcon: true,
            animation: 'scale',
            type: 'red',
            buttons: {
                cancel: {
                    text: 'Cancel',
                    btnClass: 'btn-secondary',
                    action: function() {
                        btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                    }
                },
                deleteButton: {
                    text: 'Delete',
                    btnClass: 'btn-danger',
                    action: function() {
                        var confirmDialog = this;
                        $.ajax({
                            type: 'DELETE',
                            url: route,
                            success: function(response) {
                                $('#viewModal').modal('hide');
                                confirmDialog.close();
                                toastr.success(response.message, 'Success!');
                                window.LaravelDataTables['admin-customer_datatable-table'].ajax.reload();
                            },
                            error: function(data) {
                                btn.prop('disabled', false).html('<i class="fas fa-trash"></i>');
                                var msg = 'Unable to delete user.';
                                if (data.responseJSON && data.responseJSON.message) {
                                    msg = data.responseJSON.message;
                                }
                                toastr.error(msg, 'Error!');
                            }
                        });
                        return false;
                    }
                }
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/customer/index.blade.php ENDPATH**/ ?>