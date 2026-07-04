@extends('admin.layouts.layout')
@section('title','Members Master')
@section('content')
    <div class="d-flex justify-content-between mb-3">
        <h2></h2>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary">+ New Member</a>
            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#resetScorecardModal">
                Reset Scorecard
            </button>
        </div>
    </div>

    @include('admin.layouts.errors')
    <div class="container-fluid">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Brand Name</th>
                    <th>Phone </th>
                    <th>Group</th>
                    <th>Area</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($members as $i => $member)
                    <tr>
                        <td>{{ $members->firstItem() + $i }}</td>
                        <td>{{ $member->company->company_name ?? 'N/A' }}</td>
                        <td>{{ $member->company->phone_number ?? 'N/A' }}</td>
                        <td>{{ $member->group->name }}</td>
                        <td>{{ $member->group->area }}</td>
                        <td>
                            <span class="badge {{ $member->status ? 'bg-success' : 'bg-secondary' }}">
                                {{ $member->status ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>

                            <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.members.destroy', $member) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Del</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $members->links() }}

    <!-- Reset Scorecard Modal -->
    <div class="modal fade" id="resetScorecardModal" tabindex="-1" role="dialog" aria-labelledby="resetScorecardModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resetScorecardModalLabel">Reset Scorecard</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form method="POST" action="{{ route('admin.members.resetScorecard') }}">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to reset the scorecard? This action will reset all team and member points to zero and cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button class="btn btn-danger" type="submit">Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
