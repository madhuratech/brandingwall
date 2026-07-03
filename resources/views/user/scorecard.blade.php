@extends('user.layouts.layout', ['visible' => true])
@section('content')
  <title>Score Card</title>
  <style>
    body {
      /* font-family: 'Arial', sans-serif; */
      margin: 0;
      padding: 0;
      background: #615dfa; 
      color: #fff;
      min-height: 100vh;      
      justify-content: center;
      align-items: center;
    }

  
    h1{
      font-size: 2.5rem;
      text-align: center;
      margin-top: 20px;
      color: #fff;
      text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.3);
    }

    h4{
      font-size: 2.5rem;
      text-align: center;
      color: #fff;
      text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.3);
    }

    .description {
      font-size: 1rem;
      color: #e0e0e0;
      /* margin-bottom: 30px; */
      line-height: 1.5;
      
    }

    .score-cards {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
      margin-top: -40px;
    }

    .score-card {
      background: rgba(255, 255, 255, 0.12);
      background-image: linear-gradient(135deg, rgba(255, 255, 255, 0.08), rgba(0, 0, 0, 0.2));
      backdrop-filter: blur(8px);
      padding: 20px;
      width: 210px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      text-align: center;
    }

    .score-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
    }

    .score-card img {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      object-fit: cover;
      border: 3px solid #fff;
      margin-bottom: 10px;
    }

    .score-card h2 {
      font-size: 1.2rem;
      margin-bottom: 8px;
      color: #fff;
    }

    .score-card p {
      font-size: 0.9rem;
      color: #ddd;
      margin-bottom: 12px;
    }

    .score {
      font-size: 1.5rem;
      font-weight: bold;
      color: #fff;
      padding: 10px;
      background: linear-gradient(45deg, #ff6a00, #ff8c00);
      border-radius: 50%;
      width: 60px;
      height: 60px;
      line-height: 40px;
      margin: 0 auto;
      box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
    }

    .score-card:nth-child(odd) .score {
      background: linear-gradient(45deg, #00bcd4, #009688);
    }

    .score-card:nth-child(even) .score {
      background: linear-gradient(45deg, #ff5722, #e91e63);
    }

  </style>
  
</head>
<body>
  <div class="container py-5">
    @if($banner)
    <div class="banner-container">
       <a href="{{ $banner->redirect_url }}" target="_blank"> <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}"></a>
    </div>
    @endif
    <h1>Score Card</h1>
    {{-- <h4><a class="description" href="{{URL::to('points_table')}}">
      View Points
    </a></h4> --}}
    <br><br>
    <div class="score-cards">
      @foreach($groups as $group)
      <div class="score-card">
        <img src="{{ $group->group_logo ? asset($group->group_logo) : asset('assets/img/card-1.png') }}" alt="{{ $group->name }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/card-1.png') }}'">
        <a href="{{ URL::to('points_table/'.$group->id)}}"><h2>{{ $group->name }}</h2></a>
        <div class="score">{{$group->total_points }}</div>
      </div>
      @endforeach
    </div>
  </div>
</body>
</html>
@endsection