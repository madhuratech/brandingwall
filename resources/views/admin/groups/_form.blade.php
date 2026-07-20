@props(['group'=>null])
@php  $g = $group ?? new \App\Models\Groups(); @endphp
@csrf
<div class="card-body">
    <div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Name *</label>
        <input type="text" name="name" class="form-control"
            value="{{ old('name',$g->name) }}" >
    </div>  

    <div class="col-md-6">
        <label class="form-label">Category</label>
        <input type="text" name="category" class="form-control"
            value="{{ old('category',$g->category) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Area</label>
        <input type="text" name="area" class="form-control"
            value="{{ old('area',$g->area) }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Pincode</label>
        <input type="text" name="pincode" class="form-control"
            value="{{ old('pincode',$g->pincode) }}">
    </div>

    <div class="col-md-3">
        <label class="form-label">Status</label>
        <select name="status" class="form-select">
        <option value="1" @selected(old('status',$g->status))>Active</option>
        <option value="0" @selected(!old('status',$g->status))>Inactive</option>
        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label">Group Logo</label>
        <input type="file" name="group_logo" class="form-control" accept="image/jpeg,image/png,image/webp">
        @if($g->group_logo)
            <div class="mt-2">
                <img src="{{ \App\Services\ImageUploadService::resolveUrl($g->group_logo) }}" alt="Group Logo" style="max-height:80px;border-radius:6px;border:1px solid #ddd;">
            </div>
        @endif
    </div>

    <div class="col-12 text-end">
        <button class="btn btn-success">Save</button>
        <a href="{{ route('admin.groups.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
    </div>
</div>