@section('title','Create Flashsale')
@section('content')
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h2>{{ isset($flashsale) ? 'Edit' : 'Create' }} Flash Sale</h2>
            <a href="{{ route('admin.flashsales.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        
        <form action="{{ isset($flashsale) ? route('admin.flashsales.update', $flashsale) : route('admin.flashsales.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($flashsale))
                @method('PUT')
            @endif

            <div class="card-body">
                <!-- Flash Sale Basic Information -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $flashsale->title ?? '') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="location" class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $flashsale->location ?? '') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="actual_price" class="form-label">Actual Price *</label>
                                    <input type="number" step="0.01" class="form-control @error('actual_price') is-invalid @enderror" 
                                           id="actual_price" name="actual_price" 
                                           value="{{ old('actual_price', $flashsale->actual_price ?? '') }}" required>
                                    @error('actual_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="offer_price" class="form-label">Offer Price *</label>
                                    <input type="number" step="0.01" class="form-control @error('offer_price') is-invalid @enderror" 
                                           id="offer_price" name="offer_price" 
                                           value="{{ old('offer_price', $flashsale->offer_price ?? '') }}" required>
                                    @error('offer_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="offer_banner" class="form-label">Offer Banner</label>
                                <input type="file" class="form-control @error('offer_banner') is-invalid @enderror" 
                                    id="offer_banner" name="offer_banner" accept="image/*">
                                @error('offer_banner')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                               
                                @if(isset($flashsale) && $flashsale->offer_banner)
                                    <div class="mt-2">
                                        <img src="{{ asset($flashsale->offer_banner) }}" alt="Current Banner" style="max-height: 150px;">
                                        
                                    </div>
                                @endif
                            </div>
                             <div class="col-md-6">
                                <label for="company_id" class="form-label">Company *</label>
                                <select class="form-select @error('company_id') is-invalid @enderror"  id="company_id" name="company_id" required>
                                    @foreach($companyList as $key =>$list)
                                    <option value="{{ $key }}" {{ (old('company_id', $flashsale->company_id ?? '') == $key ? 'selected' : '') }}>{{$list }}</option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="discount" class="form-label">Discount *</label>
                                    <input type="number" step="0.01" class="form-control @error('discount') is-invalid @enderror" 
                                           id="discount" name="discount" 
                                           value="{{ old('discount', $flashsale->discount ?? '') }}" required>
                                    @error('discount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="discount_type" class="form-label">Discount Type *</label>
                                    <select class="form-select @error('discount_type') is-invalid @enderror" 
                                            id="discount_type" name="discount_type" required>
                                        <option value="percentage" {{ (old('discount_type', $flashsale->discount_type ?? '') == 'percentage' ? 'selected' : '') }}>Percentage</option>
                                        <option value="fixed" {{ (old('discount_type', $flashsale->discount_type ?? '') == 'fixed' ? 'selected' : '') }}>Fixed</option>
                                    </select>
                                    @error('discount_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="scheduler_type" class="form-label">Schedule Type *</label>
                            <select class="form-select @error('scheduler_type') is-invalid @enderror" 
                                    id="scheduler_type" name="scheduler_type" required>
                                <option value="daily" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'daily' ? 'selected' : '') }}>Daily</option>
                                <option value="weekly" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'weekly' ? 'selected' : '') }}>Weekly</option>
                                <option value="monthly" {{ (old('scheduler_type', $flashsale->scheduler_type ?? '') == 'monthly' ? 'selected' : '') }}>Monthly</option>
                            </select>
                            @error('scheduler_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="start_date" class="form-label">Start Date *</label>
                                    <input type="datetime-local" class="form-control @error('start_date') is-invalid @enderror" 
                                           id="start_date" name="start_date" 
                                           value="{{ old('start_date', isset($flashsale) ? $flashsale->start_date->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="end_date" class="form-label">End Date *</label>
                                    <input type="datetime-local" class="form-control @error('end_date') is-invalid @enderror" 
                                           id="end_date" name="end_date" 
                                           value="{{ old('end_date', isset($flashsale) ? $flashsale->end_date->format('Y-m-d\TH:i') : '') }}" required>
                                    @error('end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Toggle -->
                <div class="form-check form-switch mb-3">
                    <input type="checkbox" class="form-check-input" id="is_active"
                        name="is_active" value="1" {{ old('is_active', isset($flashsale) ? $flashsale->is_active : false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
                <hr>
                
                <!-- Levels Management -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4>Levels & Slots</h4>
                        <button type="button" class="btn btn-sm btn-primary" id="add-level-btn">
                            <i class="fas fa-plus"></i> Add Level
                        </button>
                    </div>
                    
                    <div id="levels-container">
                        @if(old('levels', isset($flashsale) ? $flashsale->levels : []))
                            @foreach(old('levels', isset($flashsale) ? $flashsale->levels : []) as $index => $level)
                                <div class="level-card card mb-3">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="mb-3">
                                                    <label class="form-label">Level Name *</label>
                                                    <input type="text" class="form-control" 
                                                           name="levels[{{ $index }}][name]" 
                                                           value="{{ $level['name'] ?? $level->name }}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label">Order *</label>
                                                    <input type="number" class="form-control" 
                                                           name="levels[{{ $index }}][level_order]" 
                                                           value="{{ $level['level_order'] ?? $level->level_order }}" min="1" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label">Price *</label>
                                                    <input type="number" step="0.01" class="form-control" 
                                                           name="levels[{{ $index }}][price]" 
                                                           value="{{ $level['price'] ?? $level->price }}" min="0" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label">Total Slots *</label>
                                                    <input type="number" class="form-control" 
                                                           name="levels[{{ $index }}][total_slots]" 
                                                           value="{{ $level['total_slots'] ?? $level->total_slots }}" min="1" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <div class="mb-3">
                                                    <label class="form-label">Status</label>
                                                    <select class="form-select" name="levels[{{ $index }}][is_active]">
                                                        <option value="1" {{ (isset($level['is_active']) ? $level['is_active'] : $level->is_active) ? 'selected' : '' }}>Active</option>
                                                        <option value="0" {{ !(isset($level['is_active']) ? $level['is_active'] : $level->is_active) ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-1 d-flex align-items-end">
                                                <button type="button" class="btn btn-sm btn-danger remove-level-btn">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            
            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">Save Flash Sale</button>
                <a href="{{ route('admin.flashsales.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Add new level
    document.getElementById('add-level-btn').addEventListener('click', function() {
        const container = document.getElementById('levels-container');
        const levelCount = container.querySelectorAll('.level-card').length;
        const newIndex = levelCount;
        
        const levelCard = document.createElement('div');
        levelCard.className = 'level-card card mb-3';
        levelCard.innerHTML = `
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label class="form-label">Level Name *</label>
                            <input type="text" class="form-control" 
                                   name="levels[${newIndex}][name]" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Order *</label>
                            <input type="number" class="form-control" 
                                   name="levels[${newIndex}][level_order]" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Price *</label>
                            <input type="number" step="0.01" class="form-control" 
                                   name="levels[${newIndex}][price]" min="0" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Total Slots *</label>
                            <input type="number" class="form-control" 
                                   name="levels[${newIndex}][total_slots]" min="1" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="levels[${newIndex}][is_active]">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1 d-flex align-items-end">
                        <button type="button" class="btn btn-sm btn-danger remove-level-btn">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        container.appendChild(levelCard);
    });
    
    // Remove level
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-level-btn') || e.target.closest('.remove-level-btn')) {
            const levelCard = e.target.closest('.level-card');
            if (levelCard) {
                levelCard.remove();
                // Re-index remaining levels
                const container = document.getElementById('levels-container');
                container.querySelectorAll('.level-card').forEach((card, index) => {
                    card.querySelectorAll('[name^="levels["]').forEach(input => {
                        const name = input.getAttribute('name');
                        input.setAttribute('name', name.replace(/levels\[\d+\]/, `levels[${index}]`));
                    });
                });
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.level-card {
    position: relative;
}
.remove-level-btn {
    margin-bottom: 0.5rem;
}
</style>
@endpush