
 <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<?php $__env->startSection('title','Create Group'); ?>
<?php $__env->startSection('content'); ?>
<h2>Create Group</h2>
<?php echo $__env->make('admin.layouts.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<form action="<?php echo e(route('admin.groups.store')); ?>" method="POST" enctype="multipart/form-data">
  <div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                  
                    <div class="dropdown no-arrow">
                        <a href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.'.groups.index')); ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-list fa-sm text-white-50"></i> Groups List
                        </a>
                    </div>
                </div>               
              <?php echo $__env->make('admin.groups._form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
<?php $__env->stopSection(); ?>

</form>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/groups/create.blade.php ENDPATH**/ ?>