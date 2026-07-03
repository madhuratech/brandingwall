<div class="form-row">
    <div class="form-group col-md-4">
        {{ Form::text('media_link[]', null, ['class' => 'form-control', 'placeholder' => 'Media Link']) }}
    </div>
    <div class="form-group col-md-4">
        {{ Form::select('media_type[]', [1 => 'Image', 2 => 'Video'], null, ['class' => 'custom-select', 'placeholder' => '--Select Media Type--']) }}
    </div>
    <div class="form-group col-md-4">
        <div class="float-right">
            @if((bool)!$hideAdd)
            <a class="btn btn-primary btn-sm add_row" href="javascript:"><i class="icofont-ui-add"></i></a>
            @endif
            @if((bool)!$hideRemove)
            <a class="btn btn-warning btn-sm remove_row" href="javascript:"><i class="icofont-ui-remove"></i></a>
            @endif
        </div>
    </div>
</div>