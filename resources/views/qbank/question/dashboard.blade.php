@extends('layouts.qbank')
@section('styles')  
    <meta http-equiv="refresh" content="15" > 
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Details</h6>
</nav>
@stop
@section('content')

 <div class="container-fluid py-4">
    
      <div class="row mt-4">
       
       
      </div>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('qbank/question/entry/one')}}">Question Entry</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-warning" href ="{{url('qbank/question/view/one')}}">Question View</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('qbank/question/move/one')}}">Question Move</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('qbank/question/move/view-detail')}}">Question Move Detail</a>
          </div>
        </div>
      </div>
      <br>
      <div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('qbank/question/year-add/one')}}">Question Year Add</a>
          </div>
        </div>
      </div>
    
      <div class="row mt-4">
        
        <div class="col-lg-8">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              <h6>Question Overview</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success"></i>
                <span class="font-weight-bold">4% more</span> in 2022
              </p>
            </div>
            <div class="card-body p-3">
              <div class="chart">
                <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
              </div>
            </div>
          </div>
        </div>

         <div class="col-lg-4">

         <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Last Few Question Codes</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success" aria-hidden="true"></i>
                <span class="font-weight-bold">24%</span> today
              </p>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side">
              
              </div>
            </div>
          </div>
      </div>


      </div>

     
     
      
    </div>


@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  


});
</script>
@stop