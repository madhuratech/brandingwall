<div class="form-group">
    <div class="custom-control custom-checkbox small">
        <input type="checkbox" name="{{$name}}[]" value="{{$value}}" class="custom-control-input {{$value !== 'all' ? 'dt-checkbox' : ''}}"
            id="customCheck-{{ @$id ? $id : $value }}">
        <label class="custom-control-label" for="customCheck-{{ @$id ? $id : $value }}">{{@$label ? $label : ''}}&nbsp;</label>
    </div>
</div>
