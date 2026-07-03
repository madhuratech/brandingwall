@extends('admin.layouts.layout')
@section('title', 'Groups Management')
@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Groups</h2>
    <a href="{{ route('admin.groups.create') }}" class="btn btn-primary">+ New Group</a>
</div>

@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div>@endif
 <div class="container-fluid">
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Area</th><th>Category</th>
        <th>Status</th><th width="180">Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($groups as $i=>$group)
        <tr>
          <td>{{ $groups->firstItem()+$i }}</td>
          <td>{{ $group->name }}</td>
          <td>{{ $group->area }}</td>
          <td>{{ $group->category }}</td>
          <td>
            <span class="badge {{ $group->status?'bg-success':'bg-secondary' }}">
                {{ $group->status?'Active':'Inactive' }}
            </span>
          </td>
          <td>
            {{-- <a href="{{ route('admin.groups.show',$group) }}" class="btn btn-sm btn-info">View</a> --}}
            <a href="{{ route('admin.groups.edit',$group) }}" class="btn btn-sm btn-warning">Edit</a>
            <form action="{{ route('admin.groups.destroy',$group) }}" method="POST" class="d-inline">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-danger"
                      onclick="return confirm('Delete this group?')">Del</button>
            </form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
 </div>
{{ $groups->links() }}
@endsection
