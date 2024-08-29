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
      <div class="col-6 d-flex align-items-center"><h6 class="mb-0">Check Paid Users</h6><br></div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/razor/check/one')}}">Back</a>&nbsp;&nbsp;
          <label style="font-size: 10px;"><span style="font-size: 60px"> </span></label> 
      </div>
    </div>
  </div>

  <div class="card-body px-4 pt-2 pb-2">
    <h6 class="mb-0">Payment Details</h6>
      <div class="row"> <div class="col-12 d-flex align-items-center"> <label></label> </div> </div>
      <br>
      <div class="row">          
        <div class="col-6">
          <pre>
            <?php print_r($payData); ?>
          </pre>
        </div>
      </div>
  </div>
</div>
</div>
</div>

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  

  
  
}); 
</script>
@stop