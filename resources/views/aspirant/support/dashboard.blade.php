@extends('layouts.aspirant')
@section('styles')  
    <meta http-equiv="refresh" content="25" > 
    <style type="text/css">
      .btn-high{background: #943DB9 !important; height: 60px !important; color: white !important;font-size: 16px;}
      .btn-high1{background: #3D8AB9 !important; height: 60px !important; color: white !important;font-size: 16px;}
      .btn-high2{background: #DF3F1F !important; height: 60px !important; color: white !important;font-size: 16px;}
      .btn-high3{background: #A99E19 !important; height: 60px !important; color: white !important;font-size: 16px;}
      .btn-high4{background: #5CC52B !important; height: 60px !important; color: white !important;font-size: 16px;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Support</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-4">
<div class="row">


<div class="col-sm-12 col-xs-12 col-md-8 col-lg-8">
      <div class="row mt-4">
     
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high2" href ="{{url('aspirant/digital/user/view')}}">User Detail</a>
          </div>
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/razor/unpaid/one')}}">Razorpay Failed users</a>
          </div>
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/support/user-ticket')}}">User Tickets</a>
          </div>
        </div>

      </div>

        <br>

      <div class="row">
      
        

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high2" href ="{{url('aspirant/digital/user')}}">User Attendence</a>
          </div>  
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/mongo/enquiry/one')}}?type=support">Enquired Users</a>
          </div>
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/digital/mongo/enquiry/notregister/one')}}?type=support">Enquired Not Subscribed Users</a>
          </div>
        </div>

      </div>
      
      <br>

      

    <div class="row">
    
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/appnotinstalled/users')}}?type=support">Paid- App Not Installed User</a>
          </div>
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/facebook/enquiry')}}?type=support">Facebook-Whatsapp Enquiries</a>
          </div>
        </div>

        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/app/installed/users')}}?type=support">App Installed Users</a>
          </div>
        </div>

  
    </div>

    <br>

    <div class="row">

   
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/facebook/enquiry')}}?type=support">Facebook-Whatsapp Enquiries</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/app/installed/users')}}?type=support">App Installed Users</a>
          </div>
        </div>

    
    </div>

  
<!-- Second Column -->
<div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
  <!-- chart data -->
  <div class="row ">
    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
          <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Last Few Payment tried Users</h6>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side">
                  @php($j = 1)
                  @foreach($lastUsers as $usr)
                      <div class="timeline-block mb-3">
                        <span class="timeline-step">
                          @if($usr->payment_status == "true")
                            <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                          @elseif ($usr->payment_status == "false")
                            <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                          @elseif ($usr->payment_status == "PENDING")
                            <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                          @endif
                        </span>
                        <div class="timeline-content">
                          <h6 class="text-dark text-sm font-weight-bold mb-0">{{$usr->user_code}} -{{$usr->user_name}} </h6>
                          <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{$usr->plan_code}} - {{$usr->user_mobile}} -{{$usr->created_at}}</p>
                        </div>
                      </div>
                    @php($j++)
                  @endforeach
              </div>
            </div>
          </div>
      </div>
  </div>
</div>  

    </div>
    </div>


    

@stop
@section('scripts')

@stop