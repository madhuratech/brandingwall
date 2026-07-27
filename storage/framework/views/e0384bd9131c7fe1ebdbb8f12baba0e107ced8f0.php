
<?php $__env->startSection('title','Flashsale Master'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="col-lg-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Flashsale Master</h1>
            <div>
                <button type="button" class="btn btn-secondary me-2" id="bulkEditBtn" disabled>
                    <i class="fas fa-edit"></i> Bulk Edit Selected
                </button>
                <a href="<?php echo e(route('admin.flashsales.create')); ?>" class="btn btn-primary">Create New</a>
            </div>
        </div>

        <!-- Bulk Edit Modal -->
        <div class="modal fade" id="bulkEditModal" tabindex="-1" aria-labelledby="bulkEditModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="bulkEditModalLabel">Bulk Edit Selected Items</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="bulkEditForm">
                        <?php echo csrf_field(); ?>
                        <div class="modal-body">
                            <div class="alert alert-info">
                                <strong>Selected Count:</strong> <span id="selectedCount">0</span> items
                            </div>
                            <div class="mb-3">
                                <label for="bulk_company_id" class="form-label">Change Company</label>
                                <select name="company_id" id="bulk_company_id" class="form-select">
                                    <option value="">-- No Change --</option>
                                    <?php $__currentLoopData = $companies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $company): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($company->id); ?>" data-name="<?php echo e($company->company_name); ?>"><?php echo e($company->company_name); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <small class="text-muted">Select a company to apply to all selected items</small>
                            </div>
                            <div class="mb-3">
                                <label for="bulk_end_date" class="form-label">Change End Date</label>
                                <input type="date" name="end_date" id="bulk_end_date" class="form-control">
                                <small class="text-muted">Select a new end date to apply to all selected items</small>
                            </div>
                            <hr>
                            <div class="mb-3">
                                <label class="form-label">Quick Actions</label>
                                <div class="d-grid gap-2">
                                    <button type="button" class="btn btn-outline-primary" id="quickSameCompanyBtn">
                                        <i class="fas fa-building"></i> Set All Selected to Same Company
                                    </button>
                                    <button type="button" class="btn btn-outline-warning" id="quickExtendEndDateBtn">
                                        <i class="fas fa-calendar-plus"></i> Extend End Date by +30 Days
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Apply Bulk Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                <form action="<?php echo e(route('admin.flashsales.index')); ?>" method="GET" class="d-flex w-50">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by Title, Company, Offer ID, Location, or Status..." value="<?php echo e(request('search')); ?>">
                        <button class="btn btn-outline-primary" type="submit"><i class="fas fa-search"></i> Search</button>
                        <?php if(request('search')): ?>
                            <a href="<?php echo e(route('admin.flashsales.index')); ?>" class="btn btn-outline-secondary"><i class="fas fa-times"></i> Clear</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th width="40"><input type="checkbox" id="selectAllCheckbox"></th>
                                <th>#</th>
                                <th>Title</th>                        
                                <th>Company</th>
                                <th>Schedule</th>
                                <th>Dates</th>
                                <th>Levels</th> 
                                <th>Discount Type</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $flashSales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $flashSale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr data-id="<?php echo e($flashSale->id); ?>" data-company-id="<?php echo e($flashSale->user_id); ?>" data-end-date="<?php echo e($flashSale->end_date->format('Y-m-d')); ?>">
                                <td class="text-center">
                                    <input type="checkbox" class="rowSelector" value="<?php echo e($flashSale->id); ?>">
                                </td>
                                <td><?php echo e($key + $flashSales->firstItem()); ?></td>
                                <td><?php echo e($flashSale->title); ?></td>
                                <td class="company-cell">
    <?php
        $company = \App\Models\Company::where('id', $flashSale->user_id)->first();
    ?>
    <?php echo e($company->company_name ?? 'N/A'); ?>

</td>
                                <td><?php echo e(ucfirst($flashSale->scheduler_type)); ?></td>
                                <td class="dates-cell">
                                    <?php echo e($flashSale->start_date->format('M d, Y')); ?> - 
                                    <span class="end-date-text"><?php echo e($flashSale->end_date->format('M d, Y')); ?></span>
                                    <input type="hidden" class="end-date-value" value="<?php echo e($flashSale->end_date->format('Y-m-d')); ?>">
                                </td>
                                <td><?php echo e($flashSale->levels->count()); ?></td>
                                <td>
                                    <?php
                                        $firstLevel = $flashSale->levels->first();
                                        $discountType = $firstLevel ? $firstLevel->discount_type : 'combo';
                                    ?>
                                    <?php if($discountType === 'percentage'): ?>
                                        <span class="badge bg-primary">Percentage</span>
                                    <?php elseif($discountType === 'fixed'): ?>
                                        <span class="badge bg-success">Fixed Amount</span>
                                    <?php elseif($discountType === 'combo'): ?>
                                        <span class="badge bg-warning text-dark">Combo Offer</span>
                                    <?php elseif($discountType === 'no_price'): ?>
                                        <span class="badge bg-info">No Price Offer</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary"><?php echo e(ucfirst($discountType)); ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?php echo e($flashSale->is_active ? 'bg-success' : 'bg-secondary'); ?>">
                                        <?php echo e($flashSale->is_active ? 'Active' : 'Inactive'); ?>

                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.flashsales.edit', $flashSale)); ?>" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="<?php echo e(route('admin.flashsales.destroy', $flashSale)); ?>" method="POST" class="d-inline delete-form">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            
                <div class="mt-3">
                    <?php echo e($flashSales->links()); ?>

                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const selectAllCheckbox = document.getElementById('selectAllCheckbox');
        const rowSelectors = document.querySelectorAll('.rowSelector');
        const bulkEditBtn = document.getElementById('bulkEditBtn');
        const bulkEditModal = new bootstrap.Modal(document.getElementById('bulkEditModal'));
        const bulkEditForm = document.getElementById('bulkEditForm');
        const selectedCountSpan = document.getElementById('selectedCount');
        const bulkCompanySelect = document.getElementById('bulk_company_id');
        const bulkEndDateInput = document.getElementById('bulk_end_date');
        const quickSameCompanyBtn = document.getElementById('quickSameCompanyBtn');
        const quickExtendEndDateBtn = document.getElementById('quickExtendEndDateBtn');

        // Manual close modal function (fallback if Bootstrap JS not loaded)
        function closeModalManually() {
            var modal = document.getElementById('bulkEditModal');
            if (modal) {
                modal.classList.remove('show');
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                var backdrop = document.querySelector('.modal-backdrop');
                if (backdrop) backdrop.remove();
                document.body.classList.remove('modal-open');
                document.body.style.overflow = '';
            }
        }

        // Attach manual close to all close buttons
        document.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(btn) {
            btn.addEventListener('click', closeModalManually);
        });

        function getSelectedRows() {
            const selected = [];
            document.querySelectorAll('.rowSelector:checked').forEach(cb => {
                const row = cb.closest('tr');
                if (row) {
                    selected.push({
                        id: cb.value,
                        row: row,
                        companyId: row.dataset.companyId,
                        endDate: row.dataset.endDate
                    });
                }
            });
            return selected;
        }

        function updateBulkButtonState() {
            const selectedCount = document.querySelectorAll('.rowSelector:checked').length;
            bulkEditBtn.disabled = selectedCount === 0;
            if (selectedCountSpan) {
                selectedCountSpan.textContent = selectedCount;
            }
        }

        function getCompanyNameFromSelect(companyId) {
            const option = bulkCompanySelect.querySelector(`option[value="${companyId}"]`);
            return option ? option.getAttribute('data-name') : 'N/A';
        }

        if (selectAllCheckbox) {
            selectAllCheckbox.addEventListener('change', function() {
                rowSelectors.forEach(cb => {
                    cb.checked = selectAllCheckbox.checked;
                });
                updateBulkButtonState();
            });
        }

        rowSelectors.forEach(cb => {
            cb.addEventListener('change', function() {
                const allChecked = Array.from(rowSelectors).every(c => c.checked);
                if (selectAllCheckbox) {
                    selectAllCheckbox.checked = allChecked;
                }
                updateBulkButtonState();
            });
        });

        bulkEditBtn.addEventListener('click', function() {
            const selected = getSelectedRows();
            if (selected.length === 0) {
                alert('Please select at least one item to bulk edit.');
                return;
            }
            bulkCompanySelect.value = '';
            bulkEndDateInput.value = '';
            selectedCountSpan.textContent = selected.length;
            bulkEditModal.show();
        });

        quickSameCompanyBtn.addEventListener('click', function() {
            const selectedCompanyId = bulkCompanySelect.value;
            if (!selectedCompanyId) {
                alert('Please select a company from the dropdown first.');
                return;
            }
            
            const selectedRows = getSelectedRows();
            if (selectedRows.length === 0) return;
            
            const companyName = getCompanyNameFromSelect(selectedCompanyId);
            
            if (confirm(`Apply company "${companyName}" to ${selectedRows.length} selected item(s)?`)) {
                const ids = selectedRows.map(r => r.id);
                
                fetch('<?php echo e(route("admin.flashsales.bulkUpdateCompany")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        ids: ids,
                        company_id: selectedCompanyId
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Successfully updated company for ${selectedRows.length} item(s).`);
                        bulkEditModal.hide();
                        clearSelections();
                        window.location.reload(true);
                    } else {
                        alert('Error: ' + (data.message || 'Could not update companies.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating companies.');
                });
            }
        });
        
        quickExtendEndDateBtn.addEventListener('click', function() {
            const selectedRows = getSelectedRows();
            if (selectedRows.length === 0) return;
            
            if (confirm(`Extend end date by +30 days for ${selectedRows.length} selected item(s)?`)) {
                const ids = selectedRows.map(r => r.id);
                
                fetch('<?php echo e(route("admin.flashsales.bulkExtendEndDate")); ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({
                        ids: ids,
                        days: 30
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.results) {
                        alert(`Successfully extended end date for ${data.updated_count} item(s).`);
                        bulkEditModal.hide();
                        clearSelections();
                        window.location.reload(true);
                    } else {
                        alert('Error: ' + (data.message || 'Could not extend end dates.'));
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while extending end dates.');
                });
            }
        });
        
        bulkEditForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const selectedRows = getSelectedRows();
            if (selectedRows.length === 0) {
                alert('No items selected.');
                return;
            }
            
            const companyId = bulkCompanySelect.value;
            const endDate = bulkEndDateInput.value;
            
            if (!companyId && !endDate) {
                alert('Please select at least one field to update (Company or End Date).');
                return;
            }
            
            const ids = selectedRows.map(r => r.id);
            const payload = { ids: ids };
            if (companyId) payload.company_id = companyId;
            if (endDate) payload.end_date = endDate;
            
            fetch('<?php echo e(route("admin.flashsales.bulkUpdate")); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                },
                body: JSON.stringify(payload)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(`Successfully updated ${data.updated_count} item(s).`);
                    bulkEditModal.hide();
                    clearSelections();
                    window.location.reload(true);
                } else {
                    alert('Error: ' + (data.message || 'Update failed.'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('An error occurred while processing bulk update.');
            });
        });
        
        function clearSelections() {
            document.querySelectorAll('.rowSelector').forEach(cb => cb.checked = false);
            if (selectAllCheckbox) selectAllCheckbox.checked = false;
            updateBulkButtonState();
        }
        
        const deleteForms = document.querySelectorAll('.delete-form');
        deleteForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this item?')) {
                    e.preventDefault();
                }
            });
        });
        
        updateBulkButtonState();
    });
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .btn-sm {
        margin: 0 2px;
    }
    #selectAllCheckbox {
        cursor: pointer;
    }
    .rowSelector {
        cursor: pointer;
    }
    #bulkEditBtn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\Hp\Desktop\Brandingwall\well-known (1)\resources\views/admin/flashsales/index.blade.php ENDPATH**/ ?>