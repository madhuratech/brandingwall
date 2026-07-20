@extends('admin.layouts.layout')
@section('title', 'Banner Master')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-1"></h2>
           
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary btn-icon">
            <i class="fas fa-plus me-2"></i>Create Banner
        </a>
    </div>

    
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="50" class="ps-4">#</th>
                            <th>Preview</th>
                            <th>Title</th>
                            <th>Type</th>
                            <th>Locations</th>
                            <th>Display Count</th>
                            <th>Status</th>
                            <th width="160" class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($banners as $i => $banner)
                            <tr>
                                <td class="ps-4">{{ $banners->firstItem() + $i }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if ($banner->image)
                                            <div class="position-relative" style="width: 80px; height: 45px;">
                                                <img src="{{ \App\Services\ImageUploadService::resolveUrl($banner->image) }}" 
                                                     alt="{{ $banner->title }}" 
                                                     class="img-fluid rounded border"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            </div>
                                        @else
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                 style="width: 80px; height: 45px;">
                                                <span class="text-muted small">No Media</span>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $banner->title ?? '—' }}</div>
                                    <div class="text-muted small">{{ \Carbon\Carbon::parse($banner->created_at)->format('M d, Y') }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $banner->type == 'Locationwise' ? 'info' : 'primary' }} bg-opacity-10 text-{{ $banner->type == 'image' ? 'info' : 'primary' }}">
                                        {{ ucfirst($banner->type) }}
                                    </span>
                                </td>
                                <td>
                                    @if($banner->type == 'locationwise' && $banner->locations)
                                        @php
                                            $locations = is_array($banner->locations) 
                                                ? $banner->locations 
                                                : json_decode($banner->locations, true);
                                        @endphp
                                        <div class="d-flex flex-wrap gap-1" style="max-width: 200px;">
                                            @foreach(array_slice($locations, 0, 2) as $location)
                                                <span class="badge bg-light text-dark">{{ $location }}</span>
                                            @endforeach
                                            @if(count($locations) > 2)
                                                <span class="badge bg-light text-dark" data-bs-toggle="tooltip" 
                                                      title="{{ implode(', ', array_slice($locations, 2)) }}">
                                                    +{{ count($locations) - 2 }}
                                                </span>
                                            @endif
                                        </div>
                                    {{-- @else
                                        <span class="text-muted">All Locations</span> --}}
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-medium">{{ number_format($banner->display_count) }}</div>
                                </td>
                                <td>
                                    <form action="{{ $banner->status ? route('admin.banners.deactivate', ['banner' => $banner->id]) : route('admin.banners.activate', ['banner' => $banner->id]) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent">
                                            <span class="badge rounded-pill d-flex align-items-center bg-{{ $banner->status ? 'success' : 'secondary' }}">
                                                <span class="bullet me-1" style="width: 6px; height: 6px; border-radius: 50%; background-color: white;"></span>
                                                {{ $banner->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </button>
                                    </form>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="{{ route('admin.banners.edit', ['banner' => $banner->id]) }}" 
                                           class="btn btn-sm btn-outline-primary rounded-circle action-btn"
                                           data-bs-toggle="tooltip" title="Edit">
                                            <i class="fas fa-pencil-alt"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.banners.destroy', ['banner' => $banner->id]) }}" method="POST">
                                            @csrf @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-sm btn-outline-danger rounded-circle action-btn"
                                                    data-bs-toggle="tooltip" 
                                                    title="Delete"
                                                    onclick="return confirm('Are you sure you want to delete this banner?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="py-4">
                                        <i class="fas fa-images fa-3x text-muted mb-3"></i>
                                        <h5 class="text-muted">No banners found</h5>
                                        <p class="text-muted small">Click the "Create Banner" button to add your first banner</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($banners->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Showing {{ $banners->firstItem() }} to {{ $banners->lastItem() }} of {{ $banners->total() }} entries
                    </div>
                    {{ $banners->links() }}
                </div>
            </div>
        @endif
    </div>
@endsection

@push('styles')
<style>
    .action-btn {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }
    .table th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
        color: #6c757d;
    }
    .card-header {
        border-bottom: 1px solid rgba(0,0,0,.05);
    }
    .breadcrumb {
        font-size: 0.875rem;
        padding: 0;
        background: transparent;
        margin-bottom: 0;
    }
    .btn-icon {
        display: inline-flex;
        align-items: center;
    }
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Confirm before deleting
        document.querySelectorAll('form[action*="destroy"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Are you sure you want to delete this banner? This action cannot be undone.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush