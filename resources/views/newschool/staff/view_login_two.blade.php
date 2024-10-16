@extends('layouts.school_new')
@section('styles')  
   
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Staff</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Staff Login Details </h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/staff/dashboard')}}">Dashboard</a>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/staff/login/one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                      <thead>
                        <tr>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Tr.Id</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Mode</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">App Mode</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Check In</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Check Out</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">IP</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Agent</th>
                          <th class="text-secondary opacity-7"></th>
                        </tr>
                      </thead>
                      <tbody id="tbl_body">
                        
                        @php ($j = 1)
                        @foreach($loginDetail as $codes)
                            <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->trans_id }}</td>
                            <td>{{ $codes->user_name }}</td>
                            <td>{{ $codes->user_mode }}</td>
                            <td>{{ $codes->app_mode }}</td>
                            <td>{{ date('Y-m-d h:i:s a', strtotime($codes->check_in));  }}</td>
                            <td>{{ ($codes->check_out != "") ? date('Y-m-d h:i:s a', strtotime($codes->check_out)) : ""  }}</td>
                            <td>{{ $codes->ip_addr }}</td>
                            <td>{{ $codes->user_agent }}</td>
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
 

@stop
@section('scripts')

<script>
$(document).ready(function() 
{
    
 
}); 
</script>
@stop