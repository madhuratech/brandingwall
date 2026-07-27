
<?php $__env->startSection('content'); ?>
<?php $__env->startSection('title', 'Admin login'); ?>
<div class="row">
  <div class="col-lg-6 d-none d-lg-block bg-login-image"></div>
  <div class="col-lg-6">
    <div class="p-5">
      <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
      </div>     
        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
        <?php if(session('success')): ?>
            <div class="alert alert-success" role="alert">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>
        <?php echo e(Form::open(['url' => route(ADMIN_ROUTE_NAME_PREFIX.".login"), 'class' => "user", 'method' => 'post', 'data-parsley-validate' => true, "data-parsley-trigger" => "change"])); ?>

			<div class="form-group">
				<?php echo e(Form::text('email', '', ['class' => "form-control form-control-user", 'placeholder' => "Enter Email Address..."])); ?>

			</div>
			<div class="form-group">
				<?php echo e(Form::password('password', ['class' => "form-control form-control-user", 'placeholder' => "Password"])); ?>

			</div>
			<div class="form-group">
				<div class="custom-control custom-checkbox small">
					<input type="checkbox" name="remember" class="custom-control-input" id="customCheck">
					<label class="custom-control-label" for="customCheck">Remember Me</label>
				</div>
			</div>
			<button type="submit" class="btn btn-primary btn-user btn-block">Login</button>
    	<?php echo e(Form::close()); ?>

      <hr>
      <div class="text-center">
        <a class="small" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.'.password.request')); ?>">Forgot Password?</a>
      </div>                  
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.auth.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/auth/login.blade.php ENDPATH**/ ?>