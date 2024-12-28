@extends('layouts.bible')
@section('styles')  
    <style type="text/css">
      p { font-size: 14px !important; }
      td { font-size: 14px !important; }
          .card-1 { background:#ffffff;padding: 5px 5px; max-width: 360px; border:0px; border-radius: 20px; margin: 3px auto; }
          .highlight { font-weight: bold; color: #294; }
          .shadow1 { box-shadow: 0 5px 10px rgba(154,160,185,.05), 0 15px 40px rgba(166,173,201,.2); }
          .shadow2 { box-shadow: 0 7px 30px -10px rgba(150,170,180,0.5); }
         
          * { -webkit-user-select: none; }
    </style>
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
      <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Whatsapp Send</h6> </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/dashboard')}}">Back</a>
      </div>
    </div>
  </div>

  <div class="card-body px-4 pt-2 pb-2">
    <h6 class="mb-0">Template Name : {{$tempName}}</h6>
      <div class="row"> <div class="col-12 d-flex align-items-center"> <label></label> </div> </div>
      <br>
      <div class="row">          
        <div class="table-responsive">
           <table class="table table-striped align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Result</th>     
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Data</th>     
                </tr>
              </thead>
              <tbody id="tbl_body">
                 @php ($j = 1)
                 @foreach($userResult as $user)
                      <tr>
                          <td>{{ $j }}</td>
                          <td>{{ $user['mB'] }}</td>
                          <td>{{ $user['rS'] }}</td>
                          <td><div class="text-wrap card-1 shadow2" > {{ $user['data'] }}</div></td>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" 
                                  crossorigin="anonymous" referrerpolicy="no-referrer"> </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script>
$(document).ready(function() 
{
 
  
  

  
}); 
</script>
@stop