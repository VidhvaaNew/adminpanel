@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Schedule Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Exam Registered User List</h6>
                </div>
                @php($plnCode = base64_encode($nyType))
                <?php $dwnUrl  = url('/')."/aspirant/notification/open/download/".$plnCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/notification/open/one')}}">Back</a>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 14px;"> Notification Type : {{$nyType}} </label> <br>
                </div>
                <div class="col-6 text-end">
      
                </div>
              </div>
              <hr>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              

              <h5>NOTIFICATION OPEN USER LIST</h5>
              
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($pushDetail as $result)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->user_code }}</td>
                            <td>{{ $result->user_name }}</td>
                            <td>{{ $result->user_mobile }}</td>
                            <td>{{ $result->user_email }}</td>
                            <td>{{ $result->user_district }}</td>
                            <td>{{ $result->user_state }}</td>
                            <td>{{ $result->created_at }}</td>
                           
                        </tr>

                        @php ($j++)
                    @endforeach
                   
                  </tbody>
              </table>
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