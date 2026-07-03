@php
    $prefix = "levels[$i]";
@endphp
<div class="card p-3 mb-3 level-row">
    <div class="row">
        <div class="col-md-4">
            <label>Level Title</label>
            <input type="text" name="{{ $prefix }}[title]" class="form-control" value="{{ $level['title'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label>Slots</label>
            <input type="number" name="{{ $prefix }}[slots]" class="form-control" value="{{ $level['slots'] ?? '' }}" required>
        </div>
        <div class="col-md-4">
            <label>Price</label>
            <input type="number" step="0.01" name="{{ $prefix }}[price]" class="form-control" value="{{ $level['price'] ?? '' }}" required>
        </div>
    </div>
</div>
