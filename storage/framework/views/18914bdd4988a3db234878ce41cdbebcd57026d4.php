<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Registration Successful - KSL 20/20</title>
  <link href="https://brandingwall.com/assets/user/media/favicon.png" rel="icon">
  <link href="<?php echo e(asset('assets/vendor/bootstrap/css/bootstrap.min.css')); ?>" rel="stylesheet">
  <link href="<?php echo e(asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')); ?>" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center py-4 rounded-top-4">
                    <i class="bi bi-check-circle-fill display-4"></i>
                    <h2 class="mt-3 mb-0">Registration Successful</h2>
                </div>
                
                <div class="card-body p-5">
                    <p class="text-center text-muted mb-4">Thank you for registering with KSL 20/20. Your membership has been activated.</p>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Registration Number</div>
                        <div class="col-sm-8 text-end fw-bold text-primary"><?php echo e($registration->registration_number); ?></div>
                    </div>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Shop Name</div>
                        <div class="col-sm-8 text-end"><?php echo e($registration->name); ?></div>
                    </div>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Category</div>
                        <div class="col-sm-8 text-end"><?php echo e($registration->category); ?></div>
                    </div>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Location</div>
                        <div class="col-sm-8 text-end"><?php echo e($registration->location); ?></div>
                    </div>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Membership Plan</div>
                        <div class="col-sm-8 text-end"><?php echo e($plan->duration); ?></div>
                    </div>
                    
                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Amount Paid</div>
                        <div class="col-sm-8 text-end fw-bold text-success">₹<?php echo e($payment->total_amount); ?></div>
                    </div>

                    <div class="row mb-3 border-bottom pb-3">
                        <div class="col-sm-4 text-muted fw-bold">Payment ID</div>
                        <div class="col-sm-8 text-end small"><?php echo e($payment->payment_id); ?></div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-sm-4 text-muted fw-bold">Membership Expiry</div>
                        <div class="col-sm-8 text-end"><?php echo e(\Carbon\Carbon::parse($registration->membership_end_date)->format('d M, Y')); ?></div>
                    </div>
                    
                    <div class="d-grid gap-3 d-sm-flex justify-content-sm-center mt-5">
                        <button onclick="window.print()" class="btn btn-outline-primary px-4 py-2">
                            <i class="bi bi-download me-2"></i>Download Receipt
                        </button>
                        <a href="/" class="btn btn-primary px-4 py-2">
                            <i class="bi bi-house-door me-2"></i>Go Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/user/auth/ksl_success.blade.php ENDPATH**/ ?>