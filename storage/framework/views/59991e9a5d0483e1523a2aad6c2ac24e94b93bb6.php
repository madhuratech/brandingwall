
<?php $__env->startSection('title', 'Groups Management'); ?>
<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between mb-3">
    <h2>Groups</h2>
    <a href="<?php echo e(route('admin.groups.create')); ?>" class="btn btn-primary">+ New Group</a>
</div>

<?php if(session('success')): ?> <div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
 <div class="container-fluid">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Area</th><th>Category</th>
        <th>Status</th><th width="180">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i=>$group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
          <td><?php echo e($groups->firstItem()+$i); ?></td>
          <td><?php echo e($group->name); ?></td>
          <td><?php echo e($group->area); ?></td>
          <td><?php echo e($group->category); ?></td>
          <td>
            <span class="badge <?php echo e($group->status?'bg-success':'bg-secondary'); ?>">
                <?php echo e($group->status?'Active':'Inactive'); ?>

            </span>
          </td>
          <td>
            
            <a href="<?php echo e(route('admin.groups.edit',$group)); ?>" class="btn btn-sm btn-warning">Edit</a>
            <form action="<?php echo e(route('admin.groups.destroy',$group)); ?>" method="POST" class="d-inline">
              <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="btn btn-sm btn-danger"
                      onclick="return confirm('Delete this group?')">Del</button>
            </form>
          </td>
        </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
 </div>
<?php echo e($groups->links()); ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/groups/index.blade.php ENDPATH**/ ?>