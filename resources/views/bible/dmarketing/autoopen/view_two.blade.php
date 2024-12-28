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
      <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Plan Auto Open Result</h6> </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/dashboard')}}">Back</a>
      </div>
    </div>
  </div>

  <div class="card-body px-4 pt-2 pb-2">
    <h6 class="mb-0"></h6>
      <div class="row"> <div class="col-12 cols-sm-12 col-md-12 text-end"> {{ $templateDetail->links('vendor.pagination.softui') }} </div> </div>
      <br>
      <div class="row">          
        <div class="table-responsive">
           <table class="table table-striped align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Plan Code</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Result</th>  
                  <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>     
                </tr>
              </thead>
              <tbody id="tbl_body">
                 @php ($j = 1)
                 @foreach($templateDetail as $user)
                      <tr>
                          <td>{{ $j }}</td>
                          <td>{{ $user['plan_code'] }}</td>
                          <td>{{ $user['user_mobile'] }}</td>
                          <td>{{ $user['reply'] }}</td>
                          <td>{{ $user['created_at'] }}</td>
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