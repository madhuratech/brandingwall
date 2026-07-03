

<!-- admin/pickup_point_master/action.blade.php -->

<!-- <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX . '.pickup_point_master.edit', $id) }}" style="margin-right:12px !important;" class="btn btn-sm btn-success btn-circle" >
    <i class="fas fa-edit " ></i> 
</a> -->
<a href="javascript:" class="btn btn-danger btn-circle btn-sm table_action_delete" data-route="{{ route(ADMIN_ROUTE_NAME_PREFIX.'.pickup_point_master.destroy', $id) }}">
        <i class="fas fa-trash"></i>
    </a>