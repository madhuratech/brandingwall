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
    
    <form method="post" action =" {{ URL::to('admin/save_commision')}}"  >
        @csrf
        <div class="form-row">
            <div class="form-group col-md-4">                
                <label for="country_id">Brand name</label><br>                
                <select class="form-control " required="" name ="brand_name">
                <option value="" >Select Brand</option>
                @foreach($companyList as $key =>$list)
                <option value="{{ $key . '-' . $list }}">{{ $list }}</option>
                @endforeach
                </select>
                
            </div>
           
            <div class="form-group col-md-4">
                <label for="code_alpha_2">Commision Amount</label>
                <input class="form-control" placeholder="Enter Amount (ex.10)" required="" name="commision_amt" type="text"  id="commision_amt">
            </div>
            <div class="form-group col-md-4">                
                <label for="country_id">Commision Type</label><br>                
                <select class="form-control " required="" name ="commission_type">                
                <option value="amount">Amount</option>            
                <option value="percentage">Percentage</option>                
                </select>
                
            </div>
        </div>        
        <button type="reset" class="btn btn-secondary">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    </form>
</div>
<!-- /.container-fluid -->

<script>
  $(document).ready(function() {
    $('.select2').select2({
    closeOnSelect: false
});
});
</script>