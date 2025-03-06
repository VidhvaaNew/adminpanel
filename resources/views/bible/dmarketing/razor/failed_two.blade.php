@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
</ol>
<h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">
  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center"><h6 class="mb-0">Razor Pay Failed Users</h6><br></div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/razor/failed/one')}}">Back</a>&nbsp;&nbsp;
          <label style="font-size: 10px;"><span style="font-size: 60px"> </span></label> 
      </div>
    </div>
  </div>

  <div class="card-body px-4 pt-2 pb-2">
      <div class="row"> <div class="col-12 d-flex align-items-center"> <label></label> </div> </div>
      <br>
      <h6>Plan Code : {{$planCode}}</h6>
      <h6>Plan Name : {{$planName}}</h6>
      <h6>Date &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: {{$fromDate}} to {{$toDate}}</h6>
      <h6>total count : {{$count}}</h6>
      <div class="row">          
        <div class="table-responsive">
           <table class="table table-striped align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Alternative Mobile</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Amount</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pay Status</th>   
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">App Status</th>       
                </tr>
              </thead>
              <tbody id="tbl_body">
                 @php ($j = 1)
                @foreach($razorDetails as $user)
                      <tr>
                          <td>{{ $j }}</td>
                          <td>{{ $user->payment_no }}</td>
                          <td>{{ $user->enter_no }}</td>
                          <td>{{ $user->order_id }}</td>
                          <td>{{ $user->plan_amt }}</td>
                          <td>{{ $user->pay_status }}</td>
                          @if($user->app_status == "1")
                            <td><span class="badge bg-gradient-success">DOWNLOADED</span></td>
                          @else
                            <td><span class="badge bg-gradient-danger">NOT</span></td>
                          @endif
                      </tr>
                      @php ($j++)
                  @endforeach
              </tbody>
          </table>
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