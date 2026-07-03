@if(!@$hideView)
    <a href="javascript:" class="btn btn-info btn-circle btn-sm table_action_show"  data-route="{{ route(ADMIN_ROUTE_NAME_PREFIX.".$route.show", $id) }}">
        <i class="fas fa-eye"></i>
    </a>
@endif

@if(!@$hideEdit)

    <a href="{{ route(ADMIN_ROUTE_NAME_PREFIX.".$route.edit", $id) }}" class="btn btn-warning btn-circle btn-sm">
        <i class="fas fa-pencil-alt"></i>
    </a>
@endif


@if(!@$hideDelete)

    <a href="javascript:" class="btn btn-danger btn-circle btn-sm table_action_delete" data-route="{{ route(ADMIN_ROUTE_NAME_PREFIX.".$route.destroy", $id) }}" title="Delete User" data-toggle="tooltip">
        <i class="fas fa-trash"></i>
    </a>
@endif
