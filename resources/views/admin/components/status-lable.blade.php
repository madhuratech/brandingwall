@if((int)$status === ITEM_STATUS_ACTIVE) 
<a href="#" class="btn btn-success btn-sm btn-icon-split">
    <span class="icon text-white-50">
        <i class="fas fa-check"></i>
    </span>
    <span class="text">Active</span>
</a>
@else
<a href="#" class="btn btn-danger btn-sm btn-icon-split">
    <span class="icon text-white-50">
        <i class="fas fa-times"></i>
    </span>
    <span class="text">Inactive</span>
</a>
@endif