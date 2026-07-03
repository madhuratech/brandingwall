<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    {{ Form::model($model, ['route' => $route, 'method' => $method, 'files' => true, 'data-parsley-validate' => true, "data-parsley-trigger" => "change"]) }}
    {{ Form::hidden('city_id', $city->id) }}
    {{ Form::hidden('state_id', $city->state->id) }}
    {{ Form::hidden('country_id', $city->country->id) }}
        <div class="form-row">            
            <div class="form-group col-md-6">
                {{ Form::label('zone_name', 'Zone Name') }}
                {{ Form::text('zone_name', $model->zone_name, ['class' => 'form-control', 'placeholder' => 'Zone Name', 'required' => true]) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('pincode', 'Pincode') }}
                {{ Form::text('pincode', $model->pincode, ['class' => 'form-control', 'placeholder' => 'Pincode', 'required' => true]) }}
            </div>
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    {{ Form::close() }}
</div>
<!-- /.container-fluid -->