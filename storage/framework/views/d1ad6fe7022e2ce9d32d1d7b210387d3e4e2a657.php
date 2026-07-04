
  <!-- Scroll to Top Button-->
  <a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
  </a>

  <!-- Logout Modal-->
  <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
          <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
          </button>
        </div>
        <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
        <div class="modal-footer">
          <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
          <a class="btn btn-primary" href="<?php echo e(route(ADMIN_ROUTE_NAME_PREFIX.".logout")); ?>">Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- View Modal-->
  <div class="modal fade" id="viewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="viewModalLabel">Ready to Leave?</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body" style="overflow: auto;width: 99%;">

          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Image Preview Modal-->
  <div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="viewModalLabel">Current Image</h5>
            <button class="close" type="button" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <img class="card-img-top" src="" alt="No image found.">
          </div>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>

  <!-- Bootstrap core JavaScript-->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
  <script src="<?php echo e(asset('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js')); ?>"></script>  
  <script src="https://use.fontawesome.com/2edcefb3af.js"></script>
  <!-- Core plugin JavaScript-->
  <script src="<?php echo e(asset('assets/admin/vendor/jquery-easing/jquery.easing.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.13.2/jquery-ui.min.js" integrity="sha512-57oZ/vW8ANMjR/KQ6Be9v/+/h6bq9/l3f0Oc7vn6qMqyhvPd1cvKBRWWpzu0QoneImqr2SkmO4MSqU+RpHom3Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  <script src="<?php echo e(asset('assets/common/moment/moment.js')); ?>"></script>
  <!-- Validation scripts -->
  <script src="<?php echo e(asset('assets/admin/js/parsley.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/toastr.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/jquery-confirm.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/select2.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/jquery.mask.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/common/flatpickr/flatpickr.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/sb-admin-2.min.js')); ?>"></script>
  <!-- Page level plugins -->
  <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
  <script src="<?php echo e(asset('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/vendor/datatables/dataTables.responsive.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/vendor/datatables/responsive.bootstrap4.min.js')); ?>"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jstree/3.2.1/jstree.min.js"></script>
  <script src="<?php echo e(asset('vendor/jsvalidation/js/jsvalidation.min.js')); ?>"></script>
  <script src="<?php echo e(asset('assets/admin/js/custom.js')); ?>"></script>

  <?php echo $__env->yieldPushContent('scripts'); ?>
  <!-- Custom scripts for all pages-->
  <script>
      $(document).ready(function() {
        <?php if(session('success')): ?>
          toastr["success"]("<?php echo e(session('success')); ?>", "Yor are done!")
        <?php endif; ?>
        <?php if(session('error')): ?>
          toastr["error"]("<?php echo e(session('error')); ?>", "Something went wrong!")
        <?php endif; ?>
      })
    </script>
</body>
</html>
<?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/layouts/footer.blade.php ENDPATH**/ ?>