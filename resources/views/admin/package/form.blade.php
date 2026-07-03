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
    {{ Form::model($model, ['route' => $route, 'method' => $method, 'id' => 'package-form']) }}
    
        <div class="form-row">            
            <div class="form-group col-md-6">
                {{ Form::label('package_name', 'Package name') }}
                {{ Form::text('package_name', $model->package_name, ['class' => 'form-control', 'placeholder' => 'Package']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('validity_days', 'Validity Days') }}
                {{ Form::number('validity_days', $model->validity_days, ['class' => 'form-control', 'placeholder' => 'Validity Days']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('post_count', 'Post Count') }}
                {{ Form::number('post_count', $model->post_count, ['class' => 'form-control', 'placeholder' => 'Post Count']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('amount', 'Amount') }}
                {{ Form::number('amount', $model->amount, ['class' => 'form-control', 'placeholder' => 'Amount']) }}
            </div>
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    {{ Form::close() }}
</div>
<!-- /.container-fluid -->
@push('scripts')
{!! JsValidator::formRequest('App\Http\Requests\Admin\PackageRequest', '#package-form') !!}
@endpush