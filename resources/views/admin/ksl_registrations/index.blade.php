@extends('admin.layouts.layout')
@section('title','KSL Registered Members')
@section('content')
<div class="container-fluid">
    <div class="col-lg-12">
    <!-- Add this above your table -->
<div class="mb-3">
    <form action="{{ URL::to('admin/ksl_registrations/export') }}" method="GET" class="form-inline">
    <div class="form-group mr-2">
        <select name="status" class="form-control">
            <option value="">All Statuses</option>
            <option value="lead" {{ request('status') == 'lead' ? 'selected' : '' }}>Lead</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>Converted</option>
            <option value="not interested" {{ request('status') == 'not interested' ? 'selected' : '' }}>Not Interested</option>
        </select>
    </div>
    <div class="form-group mr-2">
        <select name="format" class="form-control">
            <option value="xlsx">Excel (XLSX)</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">
        <i class="fas fa-file-export"></i> Export
    </button>
</form>
</div>
    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>                        
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Category</th> 
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($bookings as $key => $flashSale)
                    <tr>
                        <td>{{ $key +1 }}</td>
                        <td>{{ $flashSale->name }}</td>
                        <td>{{ $flashSale->email ?? 'N/A' }}</td>
                        <td>{{ ucfirst($flashSale->phone) }}</td>
                        <td>{{ $flashSale->location }}</td> 
                        <td>{{ $flashSale->category }}</td>
                        <td>
                            <form  method="POST" class="status-form">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-select form-select-sm status-select" data-id="{{ $flashSale->id }}">
                                    <option value="lead" {{ $flashSale->status == 'lead' ? 'selected' : '' }}>Lead</option>
                                    <option value="pending" {{ $flashSale->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="converted" {{ $flashSale->status == 'converted' ? 'selected' : '' }}>Converted</option>
                                    <option value="not interested" {{ $flashSale->status == 'not interested' ? 'selected' : '' }}>Not Interested</option>
                                </select>
                            </form>
                        </td>
                       <td>
                            <form action="{{ route('admin.ksl_registrations.destroy', $flashSale->id) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger delete-btn">
                                    <span class="btn-text"><i class="fas fa-trash"></i> Delete</span>
                                    <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            {{ $bookings->links() }}
        </div>
    </div>
    </div>
</div>
@endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Status change handler
    $('.status-select').change(function() {
        const form = $(this).closest('.status-form');
        const status = $(this).val();
        const id = $(this).data('id');
        const url = "{{ url('admin/ksl_registrations/update_status') }}" + '/' + id;
        $.ajax({
            url: url,
            type: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}',
                status: status,
                
            },
            success: function(response) {
                // Show success message
                alert('Status updated successfully');
                // Optional: Update the UI without reloading
                // You could change the badge color based on status
            },
            error: function(xhr) {
                alert('Error updating status');
                console.error(xhr.responseText);
            }
        });
    });

    // Delete confirmation with better UX
    $('.delete-form').submit(function(e) {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this record? This action cannot be undone.')) {
            this.submit();
        }
    });
});
</script>
<script>
document.querySelectorAll('.delete-btn').forEach(button => {
    button.addEventListener('click', function(e) {
        e.preventDefault();
        const form = this.closest('form');
        const spinner = this.querySelector('.spinner-border');
        const btnText = this.querySelector('.btn-text');
        
        btnText.classList.add('d-none');
        spinner.classList.remove('d-none');
        
        // You can keep the simple confirm or use SweetAlert as above
        if (confirm('Are you sure?')) {
            form.submit();
        } else {
            btnText.classList.remove('d-none');
            spinner.classList.add('d-none');
        }
    });
});
</script>