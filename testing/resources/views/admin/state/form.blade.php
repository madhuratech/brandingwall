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
        <div class="form-row">
            <div class="form-group col-md-6">                
                {{ Form::label('country_id', 'Country name') }}<br/>                
                {{ Form::select('country_id', $countryList, $model->country_id, ['class' => 'form-control selectpicker', 'placeholder' => 'Select Country', 'required' => true, 'data-parsley-errors-container' => "#countryErrorContainer"]) }}
                <span id="countryErrorContainer"></span>
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('state_name', 'State Name') }}
                {{ Form::text('state_name', $model->state_name, ['class' => 'form-control', 'placeholder' => 'State Name', 'required' => true]) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('code_alpha_2', 'State Code') }}
                {{ Form::text('code_alpha_2', $model->code_alpha_2, ['class' => 'form-control', 'placeholder' => 'State Code', 'required' => true]) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('capital', 'Capital') }}
                {{ Form::text('capital', $model->capital, ['class' => 'form-control', 'placeholder' => 'Capital', 'required' => true]) }}
            </div>
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    {{ Form::close() }}
</div>
<!-- /.container-fluid -->