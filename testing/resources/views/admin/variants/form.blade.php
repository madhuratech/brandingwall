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
    
    <form method="post" action="{{ route('admin.variants.store') }}">  
        @csrf        
        <div class="form-row">            
           
            <div class="form-group col-md-4">
                <label for="code_alpha_2">Category</label>
                <input class="form-control" placeholder="Enter category"  name="name" type="text" >
            </div>
            <div class="form-group col-md-4">
                <label for="capital">Options</label>
                <input class="form-control" placeholder="example(S,M,L,XL)"  name="options" type="text">
            </div> 
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    </form>
</div>
<!-- /.container-fluid -->
