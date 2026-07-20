@props(['banner' => null])
@php $b = $banner ?? new \App\Models\Banner(); @endphp

<div class="card-body">
    <div class="row">
        <!-- Title Field -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control rounded-3" 
                   value="{{ old('title', $b->title) }}" placeholder="Enter banner title" required>
            @error('title')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Type Field -->
        <div class="col-md-6 mb-3">
            <label class="form-label fw-bold">Type <span class="text-danger">*</span></label>
            <select name="type" id="bannerType" class="form-select rounded-3" required>
                <option value="" disabled selected>Select Banner Type</option>
                <option value="pagewise" @selected(old('type', $b->type) == 'pagewise')>Pagewise</option>
                <option value="locationwise" @selected(old('type', $b->type) == 'locationwise')>LocationWise</option>
            </select>
            @error('type')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Image Upload -->
    <div class="mb-4">
        <label class="form-label fw-bold">Banner Image @if(!$b->exists)<span class="text-danger">*</span>@endif</label>
        <div class="border rounded-3 p-3 bg-light">
            @if($b->exists && $b->image)
                <div class="mb-3">
                    <p class="small text-muted mb-2">Current Image:</p>
                    <img src="{{ \App\Services\ImageUploadService::resolveUrl($b->image) }}" alt="Banner Image" height="100" class="rounded-2 border p-1 bg-white">
                </div>
            @endif
            <input type="file" name="image" class="form-control rounded-3" accept="image/*" @if(!$b->exists) required @endif>
            <div class="form-text">Recommended size: 1200x400 pixels. Max 2MB.</div>
            @error('image')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- Locations Field -->
    <div class="mb-4" id="locationsField" style="{{ old('type', $b->type) != 'locationwise' ? 'display: none;' : '' }}">
        <label class="form-label fw-bold">Locations</label>
        <select name="locations[]" id="locationsSelect" class="form-select select2-multiple rounded-3" multiple @if(old('type', $b->type) == 'locationwise') required @endif>
            @php
                $currentLocations = $b->exists 
                    ? (is_array($b->locations) 
                        ? $b->locations 
                        : json_decode($b->locations, true) ?? [])
                    : old('locations', []);
            @endphp
            @if(in_array('All Location', $currentLocations))
                <option value="All Location" selected>All Location</option>
            @endif
            @foreach($currentLocations as $locVal)
                @if($locVal !== 'All Location')
                    @php
                        $zone = \App\Models\Zone::where('zone_id', $locVal)
                            ->orWhere('zone_name', $locVal)
                            ->first();
                    @endphp
                    @if($zone)
                        <option value="{{ $zone->zone_id }}" selected>{{ $zone->zone_name }}</option>
                    @endif
                @endif
            @endforeach
        </select>
        @error('locations')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
    <div class="row">
        <div class="col-md-6">
            <label class="form-label">Company Name *</label>
            <select name="user_id" id="companySelect" class="form-select select2" required>
                <option value="">Select Company</option> <!-- Add empty option -->
                @foreach($companyList as $key => $list) 
                    <option value="{{ $key }}" 
                            @selected(old('user_id', $b->user_id) == $key)> 
                        {{ $list }}
                    </option>
                @endforeach
            </select>
        </div>
            <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Redirect Url <span class="text-danger">*</span></label>
                    <input type="url" name="redirect_url" class="form-control rounded-3" 
                            value="{{ old('redirect_url', $b->redirect_url) }}" placeholder="Enter Redirect Url" required>
                    @error('redirect_url')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
            </div>
    </div>   

    <!-- Status Field -->
    <div class="mb-4">
        <label class="form-label fw-bold">Status</label>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="status" id="statusSwitch" 
                   value="1" {{ old('status', $b->status ?? 1) ? 'checked' : '' }}>
            <label class="form-check-label" for="statusSwitch">
                {{ old('status', $b->status ?? 1) ? 'Active' : 'Inactive' }}
            </label>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="d-flex justify-content-between align-items-center border-top pt-4">
        <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary rounded-3 px-4">
            <i class="fas fa-arrow-left me-2"></i>Cancel
        </a>
        <button type="submit" class="btn btn-primary rounded-3 px-4">
            <i class="fas fa-save me-2"></i>{{ isset($banner) ? 'Update' : 'Create' }} Banner
        </button>
    </div>
</div>

@push('styles')
<!-- Select2 Bootstrap 5 Theme -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    .form-control, .form-select {
        border-radius: 8px !important;
        padding: 10px 15px;
    }
    .form-label {
        font-weight: 500;
        color: #495057;
    }
    .card-body {
        padding: 2rem;
    }

    /* Style the Company select2 single-select selection box */
    .select2-container--default .select2-selection--single {
        border: 1px solid #d1d3e2 !important;
        border-radius: 8px !important;
        height: 44px !important; /* matches standard inputs height */
        padding: 0 15px !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
        background-color: #fff !important;
        position: relative !important;
    }

    /* Style the rendered text inside single-select */
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        padding: 0 !important;
        margin: 0 !important;
        line-height: normal !important; /* let flexbox center it */
        color: #6e707e !important;
        font-size: 1rem !important;
    }

    /* Style the arrow inside single-select */
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        top: 0 !important;
        right: 15px !important;
        display: flex !important;
        align-items: center !important;
    }

    /* Adjust arrow position if there is an allowClear button */
    .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 25px !important;
        height: 100% !important;
        display: flex !important;
        align-items: center !important;
        color: #e74a3b !important;
    }

    /* Style the Locations select2 container selection box */
    .select2-container--bootstrap-5 .select2-selection--multiple,
    .select2-container--default .select2-selection--multiple {
        border: 1px solid #d1d3e2 !important; /* Matches Bootstrap 4 form-control border */
        border-radius: 8px !important;
        min-height: 38px !important; /* Compact minimal height */
        padding: 2px 8px !important;
        box-shadow: none !important;
        transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
        width: 100% !important;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        background-color: #fff !important;
    }

    /* Focus state */
    .select2-container--bootstrap-5.select2-container--focus .select2-selection--multiple,
    .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #bac8f3 !important; /* Brand primary focus color light border */
        box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25) !important; /* SB Admin 2 focus shadow */
        outline: 0;
    }

    /* Style the chosen multiple items (tags) to fit inside compact selection box */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice,
    .select2-container--default .select2-selection--multiple .select2-selection__choice {
        font-size: 13px !important;
        padding: 2px 6px !important;
        margin: 2px 4px 2px 0 !important;
        border-radius: 4px !important;
        border: 1px solid #d1d3e2 !important;
        background-color: #f8f9fc !important;
        color: #4e73df !important;
        display: inline-flex !important;
        align-items: center !important;
    }

    /* Style chosen item close/remove button */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__choice__remove,
    .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #e74a3b !important;
        margin-right: 5px !important;
        border: none !important;
        background: transparent !important;
        font-weight: bold !important;
        cursor: pointer !important;
    }

    /* Style inline search box container inside select2 multiple */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search--inline,
    .select2-container--default .select2-selection--multiple .select2-search--inline {
        margin: 2px 0 !important;
        line-height: 1.5 !important;
    }

    /* Style inline search field inside selection box */
    .select2-container--bootstrap-5 .select2-selection--multiple .select2-search__field,
    .select2-container--default .select2-selection--multiple .select2-search__field {
        height: 28px !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Style the dropdown container */
    .select2-container--bootstrap-5 .select2-dropdown,
    .select2-container--default .select2-dropdown {
        border: 1px solid #d1d3e2 !important;
        border-radius: 8px !important;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15) !important; /* Dropdown shadow */
        overflow: hidden !important;
        z-index: 9999 !important;
    }

    /* Limit dropdown results list height and enable scrolling */
    .select2-container--bootstrap-5 .select2-results__options,
    .select2-container--default .select2-results__options {
        max-height: 400px !important; /* Increased dropdown scroll height */
        overflow-y: auto !important;
        overflow-x: hidden !important;
    }

    /* Custom scrollbar styling */
    .select2-container--bootstrap-5 .select2-results__options::-webkit-scrollbar,
    .select2-container--default .select2-results__options::-webkit-scrollbar {
        width: 6px;
    }
    .select2-container--bootstrap-5 .select2-results__options::-webkit-scrollbar-track,
    .select2-container--default .select2-results__options::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    .select2-container--bootstrap-5 .select2-results__options::-webkit-scrollbar-thumb,
    .select2-container--default .select2-results__options::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    .select2-container--bootstrap-5 .select2-results__options::-webkit-scrollbar-thumb:hover,
    .select2-container--default .select2-results__options::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Style individual list items */
    .select2-container--bootstrap-5 .select2-results__option,
    .select2-container--default .select2-results__option {
        padding: 8px 12px !important;
        font-size: 14px !important;
        color: #3a3b45 !important; /* Text color */
        border-bottom: 1px solid #f8f9fc;
        white-space: nowrap;
        text-overflow: ellipsis;
        overflow: hidden;
    }

    /* Hover highlight */
    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background-color: #4e73df !important; /* Brand primary blue */
        color: #ffffff !important;
    }

    /* Selected state */
    .select2-container--bootstrap-5 .select2-results__option[aria-selected=true],
    .select2-container--default .select2-results__option[aria-selected=true] {
        background-color: #eaecf4 !important; /* Light grey/blue */
        color: #4e73df !important;
        font-weight: 500;
    }
</style>
@endpush

@push('scripts')
<script>
    // Toggle status switch label
    document.getElementById('statusSwitch').addEventListener('change', function() {
        const label = this.nextElementSibling;
        label.textContent = this.checked ? 'Active' : 'Inactive';
    });

    $(document).ready(function() {
        const bannerType = document.getElementById('bannerType');
        const locationsField = document.getElementById('locationsField');
        const locationsSelect = document.getElementById('locationsSelect');

        // Toggle locations visibility and required attribute
        function toggleLocationsVisibility() {
            if (bannerType.value === 'locationwise') {
                locationsField.style.display = 'block';
                locationsSelect.setAttribute('required', 'required');
            } else {
                locationsField.style.display = 'none';
                locationsSelect.removeAttribute('required');
                $(locationsSelect).val(null).trigger('change');
            }
        }

        bannerType.addEventListener('change', toggleLocationsVisibility);

        // Initialize Select2 with AJAX for Locations
        $(locationsSelect).select2({
            theme: 'bootstrap-5',
            placeholder: "Select locations",
            width: '100%',
            dropdownParent: $('#locationsField'),
            closeOnSelect: false,
            language: {
                noResults: function() {
                    return "No locations available.";
                },
                searching: function() {
                    return "Searching locations...";
                },
                errorLoading: function() {
                    return "Error loading locations.";
                }
            },
            ajax: {
                url: "{{ route('user.zone-search') }}",
                dataType: 'json',
                delay: 250,
                data: function (params) {
                    return {
                        q: params.term // search term
                    };
                },
                processResults: function (data, params) {
                    var results = $.map(data, function (item) {
                        return {
                            id: item.value,
                            text: item.text
                        }
                    });

                    // Add "All Location" option at the top if search term matches or is empty
                    var term = params.term || '';
                    if ('all location'.indexOf(term.toLowerCase()) > -1) {
                        var exists = results.some(function(item) {
                            return item.id === 'All Location';
                        });
                        if (!exists) {
                            results.unshift({
                                id: 'All Location',
                                text: 'All Location'
                            });
                        }
                    }

                    return {
                        results: results
                    };
                },
                cache: true
            }
        });

        // Initialize visibility on page load
        toggleLocationsVisibility();
    });
</script>
<script>
$(document).ready(function() {
    $('#companySelect').select2({
        placeholder: "Search for a company...",
        allowClear: true,
        padding:'0px'
    });
    
    @if($b->exists)
    $('#companySelect').val({{ old('user_id', $b->user_id) }}).trigger('change');
    @endif
});
</script>
@endpush