<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sale Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    
    <div class="card">
        <div class="card-header">
            <h4>Booked By  : {{$data['name']}}</h4>
            
            
            <h4>Flash Sale Details : {{$sale_details->title}}</h4>
        </div>
        <div class="card-body">
            
            <p>{{$sale_details->content}}</p>
            
            <p>Offer ID :  <span style="font-size:20px;font-weight:bold">#{{$sale_details->offer_id}}</span></p>
             
            <p>Order ID :  <span style="font-size:20px;font-weight:bold">#{{$order_id}}</span>  </p>
            
        </div>
    </div>
    
    <div class="card">
        <div class="card-header">
            <img src="{{\App\Services\ImageUploadService::resolveUrl($brand_details->comapny_logo)}}" style="width:100px">
            <h4>Company Name : {{$brand_details->company_name}}</h4>
        </div>
        <div class="card-body">
            <p>{{$brand_details->description}}</p>
            <p><b></b> Email : </b> {{$brand_details->email}}</p>
            <p><b></b> Phone Number : </b> {{$brand_details->phone_number}}</p>
            <p><b></b> Address : </b> {{$brand_details->address_line_1}},{{$brand_details->address_line_2}},{{$brand_details->city_id}},{{$brand_details->state_id}} - {{$brand_details->pincode}}</p>
            <p><b></b> Visit Our Website : </b> {{$brand_details->website}}</p>
        </div>
    </div>
    
</body>
</html>