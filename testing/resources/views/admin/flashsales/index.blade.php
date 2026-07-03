@extends('admin.layouts.layout')
@section('title','Flashsale Master')
@section('content')
<div class="container-fluid">
    <div class="col-lg-12">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1></h1>
        <a href="{{ route('admin.flashsales.create') }}" class="btn btn-primary">Create New</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>                        
                        <th>Company</th>
                        <th>Schedule</th>
                        <th>Dates</th>
                        <th>Levels</th> 
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($flashSales as $key =>$flashSale)
                    <tr>
                        <td>{{ $key +1 }}</td>
                        <td>{{ $flashSale->title }}</td>
                        <td>{{ $flashSale->company->company_name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($flashSale->scheduler_type) }}</td>
                        <td>
                            {{ $flashSale->start_date->format('M d, Y') }} - 
                            {{ $flashSale->end_date->format('M d, Y') }}
                        </td>
                        <td>{{ $flashSale->levels->count() }}</td>
                        <td>
                            <span class="badge {{ $flashSale->is_active ? 'bg-success' : 'bg-secondary' }}">
                                {{ $flashSale->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.flashsales.edit', $flashSale) }}" class="btn btn-sm btn-primary">Edit</a>
                            <form action="{{ route('admin.flashsales.destroy', $flashSale) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{ $flashSales->links() }}
        </div>
    </div>
    </div>
</div>
@endsection