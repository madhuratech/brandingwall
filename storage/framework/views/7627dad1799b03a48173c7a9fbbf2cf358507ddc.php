<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['group'=>null]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['group'=>null]); ?>
<?php foreach (array_filter((['group'=>null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>
<?php  $g = $group ?? new \App\Models\Groups(); ?>
<?php echo csrf_field(); ?>
<div class="card-body">
    <div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control"
            value="<?php echo e(old('name',$g->name)); ?>" >
    </div>  

    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control"
            value="<?php echo e(old('category',$g->category)); ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label">Area</label>
        <input type="text" name="area" class="form-control"
            value="<?php echo e(old('area',$g->area)); ?>">
    </div>

    <div class="col-md-3">
        <label class="form-label">Pincode</label>
        <input type="text" name="pincode" class="form-control"
            value="<?php echo e(old('pincode',$g->pincode)); ?>">
    </div>

    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
        <option value="1" <?php if(old('status',$g->status)): echo 'selected'; endif; ?>>Active</option>
        <option value="0" <?php if(!old('status',$g->status)): echo 'selected'; endif; ?>>Inactive</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Group Logo</label>
        <input type="file" name="group_logo" class="form-control" accept="image/jpeg,image/png,image/webp">
        <?php if($g->group_logo): ?>
            <div class="mt-2">
                <img src="<?php echo e(asset($g->group_logo)); ?>" alt="Group Logo" style="max-height:80px;border-radius:6px;border:1px solid #ddd;">
            </div>
        <?php endif; ?>
    </div>

    <div class="col-12 text-end">
        <button class="btn btn-success">Save</button>
        <a href="<?php echo e(route('admin.groups.index')); ?>" class="btn btn-secondary">Cancel</a>
    </div>
    </div>
</div><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/groups/_form.blade.php ENDPATH**/ ?>