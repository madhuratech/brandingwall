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
    {{ Form::model($model, ['route' => $route, 'method' => $method, 'id' => 'customer-form']) }}    
        <div class="form-row">            
            <div class="form-group col-md-6">
                {{ Form::label('name', 'Brand Name') }}
                {{ Form::text('name', $model->name, ['class' => 'form-control', 'placeholder' => 'Brand Name']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('email', 'Email address') }}
                {{ Form::email('email', $model->email, ['class' => 'form-control', 'placeholder' => 'Your E-mail']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('phone_number', 'Phone Number') }}
                {{ Form::number('phone_number', $model->phone_number, ['class' => 'form-control', 'placeholder' => 'Your Phone number']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('company_name', 'Company Name') }}
                {{ Form::text('company_name', $model->company_name, ['class' => 'form-control', 'placeholder' => 'Company Name']) }}
            </div>
            <div class="form-group col-md-6">
                {{ Form::label('company_logo', 'Company Logo') }}
                {{ Form::file('company_logo', $model->company_logo, ['class' => 'form-control', 'placeholder' => 'Company Logo']) }}
            </div> 
            <div class="form-group col-md-6">
                {{ Form::label('cover_image', 'Cover Image') }}
                {{ Form::file('cover_img', $model->cover_img, ['class' => 'form-control', 'placeholder' => 'Cover Image']) }}
            </div>
           
            <div class="form-group col-md-6">
                {{ Form::label('gender', 'Gender') }}
                {{ Form::select('gender', gender(), $model->gender, ['class' => 'custom-select', 'data-placeholder' => 'Select Gender']) }}
            </div>
            {{-- <div class="form-group">
                <div class="form-check" style="margin-top: 2.5rem;">
                    {{ Form::checkbox('account_type', 2, (int)$model->account_type === 3 ? true : false, ['class' => 'form-check-input', 'id' => 'validationFormCheck1']) }}
                    <label class="form-check-label" for="validationFormCheck1">Enable Brand Promotion?</label>
                </div>
            </div> --}}
            <div class="form-group col-md-6">
                {{ Form::label('password', 'Password') }}
                {{ Form::password('password', ['class' => 'form-control', 'placeholder' => 'Password']) }}
            </div>
            {{-- <div class="form-group col-md-6">
                {{ Form::label('password_confirmation', 'Confirm Password') }}
                {{ Form::password('password_confirmation', ['class' => 'form-control', 'placeholder' => 'Confirm your passowrd']) }}
            </div> --}}
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    {{ Form::close() }}
</div>
<!-- /.container-fluid -->
