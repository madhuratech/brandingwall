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
    {{ Form::hidden('state_id', $state->id) }}
    {{ Form::hidden('country_id', $state->country->id) }}
        <div class="form-row">            
            <div class="form-group col-md-6">
                {{ Form::label('city_name', 'District Name') }}
                {{ Form::text('city_name', $model->city_name, ['class' => 'form-control', 'placeholder' => 'District Name', 'required' => true]) }}
            </div>
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    {{ Form::close() }}
</div>
<!-- /.container-fluid -->