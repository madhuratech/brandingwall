<!-- jQuery (required for Select2) -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@props(['member' => null, 'groups', 'companies'])

@csrf
@php  $m = $member ?? new \App\Models\Member(); @endphp
<div class="card-body">
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Group *</label>
    <select name="group_id" class="form-select" required>
      <option value="">-- Select Group --</option>
      @foreach($groups as $id=>$name)
         <option value="{{ $id }}" @selected(old('group_id',$m->group_id)==$id)>{{ $name }}</option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">Member *</label>
    <select name="company_id" class="form-select select2" required>     
      @foreach($company as $companyItem)   
        <option value="{{ $companyItem->id }}" 
                @selected(old('company_id', $m->company_id) == $companyItem->id)>
            {{ $companyItem->company_name }} - {{ $companyItem->phone_number }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-12 text-end">
    <button class="btn btn-success">Save</button>
    <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">Cancel</a>
  </div>
</div>
</div> 
<script>
$(document).ready(function() {
    $('.select2').select2({
        placeholder: "Search for a company...",
        allowClear: true
    });
    
    @if($m->exists)
    $('.select2').val({{ old('company_id', $m->company_id) }}).trigger('change');
    @endif

    });
    
</script>