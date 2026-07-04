
<?php $__env->startSection('title','Members Master'); ?>
<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-between mb-3">
        <h2></h2>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.members.create')); ?>" class="btn btn-primary">+ New Member</a>
            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#resetScorecardModal">
                Reset Scorecard
            </button>
        </div>
    </div>

    <?php echo $__env->make('admin.layouts.errors', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="container-fluid">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Phone </th>
                    <th>Group</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($members->firstItem() + $i); ?></td>
                        <td><?php echo e($member->company->company_name ?? 'N/A'); ?></td>
                        <td><?php echo e($member->company->phone_number ?? 'N/A'); ?></td>
                        <td><?php echo e($member->group->name); ?></td>
                        <td><?php echo e($member->group->area); ?></td>
                        <td>
                            <span class="badge <?php echo e($member->status ? 'bg-success' : 'bg-secondary'); ?>">
                                <?php echo e($member->status ? 'Active' : 'Inactive'); ?>

                            </span>
                        </td>
                        <td>

                            <a href="<?php echo e(route('admin.members.edit', $member)); ?>" class="btn btn-sm btn-warning">Edit</a>
                            <form action="<?php echo e(route('admin.members.destroy', $member)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <?php echo e($members->links()); ?>


    <!-- Reset Scorecard Modal -->
    <div class="modal fade" id="resetScorecardModal" tabindex="-1" role="dialog" aria-labelledby="resetScorecardModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetScorecardModalLabel">Reset Scorecard</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="<?php echo e(route('admin.members.resetScorecard')); ?>">
                    <?php echo csrf_field(); ?>
                    <div class="modal-body">
                        <p>Are you sure you want to reset the scorecard? This action will reset all team and member points to zero and cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button class="btn btn-danger" type="submit">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/members/index.blade.php ENDPATH**/ ?>