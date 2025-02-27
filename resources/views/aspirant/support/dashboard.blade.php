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
    
      <div class="row mt-4">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high2" href ="{{url('aspirant/logdetails/adminwise')}}">All Log Details</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high2" href ="{{url('aspirant/digital/user/view')}}">User Detail</a>
          </div>
        </div>

        <!-- <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high" href ="{{url('aspirant/plan/subscribe/view/one')}}">Plan Subscribed Users</a>
          </div>
        </div> -->

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/digital/mongo/enquiry/one')}}">Website Enquiry</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/razor/paid/one')}}">Razorpay Paid users</a>
          </div>
        </div>
      </div>

        <br>

      <div class="row">
        

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/razor/unpaid/one')}}">Razorpay Failed users</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/support/user-ticket')}}">User Tickets</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high2" href ="{{url('aspirant/digital/user')}}">User Attendence</a>
          </div>
      </div>

      <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/razor/unpaid/one')}}">Razorpay Failed users</a>
          </div>
        </div>

        


      </div>
 
      <br>

      

    <div class="row">

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high4" href ="{{url('aspirant/digital/mongo/enquiry/one')}}?type=support">Enquired Users</a>
          </div>
        </div>

      <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/digital/mongo/enquiry/notregister/one')}}?type=support">Enquired Not Subscribed Users</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high3" href ="{{url('aspirant/plan/subscribe/view/one')}}?type=support">Plan Subscribed Users</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-high1" href ="{{url('aspirant/appnotinstalled/users')}}?type=support">Paid- App Not Installed User</a>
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
    
    </div>


@stop
@section('scripts')

@stop