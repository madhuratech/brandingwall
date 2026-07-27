<div class="form-group">
    <div class="custom-control custom-checkbox small">
        <input type="checkbox" name="<?php echo e($name); ?>[]" value="<?php echo e($value); ?>" class="custom-control-input <?php echo e($value !== 'all' ? 'dt-checkbox' : ''); ?>"
            id="customCheck-<?php echo e(@$id ? $id : $value); ?>">
        <label class="custom-control-label" for="customCheck-<?php echo e(@$id ? $id : $value); ?>"><?php echo e(@$label ? $label : ''); ?>&nbsp;</label>
    </div>
</div>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/datatables/status-checkbox.blade.php ENDPATH**/ ?>