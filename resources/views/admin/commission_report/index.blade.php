@extends('admin.layouts.layout')
@section('content')
@section('title', 'Leads/Payment History Management')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <!-- Dropdown Card Example -->
            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Leads History List</h6>      
                    
                </div> 
                <div class="table-responsive">
                        <!-- <a  class="btn btn-primary "  href = "{{ URL::to('admin/lead_cost/create') }}"
                        style = "float:right;margin-right: 23px;margin-top: 10px;">ADD</a></br></br> -->
                <!-- Card Body -->
                <div class="card-body">
                <form method="post" action =" {{ URL::to('admin/export_commission_report')}}"  >
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-4">                
                            <label for="country_id">Brand name</label><br>                
                            <select class="form-control " required="" name ="brand_id">
                            <option value="all" >All</option>
                            @foreach($companyList as $key =>$list)
                            <option value="{{ $key }}">{{ $list }}</option>
                            @endforeach
                            </select>
                            
                        </div>
                    
                        <div class="form-group col-md-4">
                            <label for="code_alpha_2">From Date</label>
                            <input class="form-control"  required="" name="from_date" type="date"  id="from_date">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="code_alpha_2">To Date</label>
                            <input class="form-control"  required="" name="to_date" type="date"  id="to_date">
                        </div>
                       
                    </div>        
                    
                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                </form>
                    </div>
                </div>
            </div>

            <div class="card shadow mb-4 border-bottom-primary">
                <!-- Card Header - Dropdown -->
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Payment History List</h6>      
                    
                </div> 
                <div class="table-responsive">                
                <div class="card-body">
                <form method="post" action =" {{ URL::to('admin/export_payment_history_report')}}"  >
                    @csrf
                    <div class="form-row">
                        <div class="form-group col-md-4">                
                            <label for="country_id">Brand name</label><br>                
                            <select class="form-control " required="" name ="brand_id">
                            <option value="all" >All</option>
                            @foreach($companyList as $key =>$list)
                            <option value="{{ $key }}">{{ $list }}</option>
                            @endforeach
                            </select>
                            
                        </div>
                    
                        <div class="form-group col-md-4">
                            <label for="code_alpha_2">From Date</label>
                            <input class="form-control"  required="" name="from_date" type="date"  id="from_date">
                        </div>
                        <div class="form-group col-md-4">
                            <label for="code_alpha_2">To Date</label>
                            <input class="form-control"  required="" name="to_date" type="date"  id="to_date">
                        </div>
                      
                    </div>        
                    
                    <button type="submit" class="btn btn-primary float-right">Submit</button>
                </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
 <!-- Modal -->

@endsection
@push('scripts')

@endpush
