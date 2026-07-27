<?php if(!@$hideView): ?>
    <a href="javascript:" class="btn btn-info btn-circle btn-sm table_action_show"  data-route="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.".$route.show", $id)); ?>">
        <i class="fas fa-eye"></i>
    </a>
<?php endif; ?>

<?php if(!@$hideEdit): ?>

    <a href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.".$route.edit", $id)); ?>" class="btn btn-warning btn-circle btn-sm">
        <i class="fas fa-pencil-alt"></i>
    </a>
<?php endif; ?>


<?php if(!@$hideDelete): ?>

    <a href="javascript:" class="btn btn-danger btn-circle btn-sm table_action_delete" data-route="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.".$route.destroy", $id)); ?>" title="Delete User" data-toggle="tooltip">
        <i class="fas fa-trash"></i>
    </a>
<?php endif; ?>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/datatables/action.blade.php ENDPATH**/ ?>