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
    
    <form method="post" action =" {{ URL::to('admin/save_payment')}}"  >
        @csrf

        <div class="form-row">
            <div class="form-group col-md-6">                
                <label for="country_id">Country name</label><br>                
                <select class="form-control " required="" name ="client_id">
                    <option value="" >Select Brand</option>
                    @foreach($companyList as $key =>$list)
                    <option value="{{ $key }}">{{ $list }}</option>
                    @endforeach
                    </select>
                <span id="countryErrorContainer"></span>
            </div>
            <div class="form-group col-md-6">
                <label for="received_amount">Recived Amount</label>
                <input class="form-control" placeholder="Recived Amount" required="" name="received_amount" type="text"  >
            </div>
            <div class="form-group col-md-6">
                <label for="payment_date">Payment Date</label>
                <input class="form-control" placeholder="Payment Date" required="" name="payment_date" type="date" >
            </div>
            <div class="form-group col-md-6">
                <label for="payment_mode">Payment Mode</label>
                <select class="form-control " required="" name ="payment_mode">
                    <option value = "online" >Online</option>
                    <option value = "cash" >Cash</option>
                </select>
            </div>
        </div>
              
        {{-- <button type="reset" class="btn btn-secondary">Reset</button> --}}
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