@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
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
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Dail Task Exam Report</h6>
                </div>
                <div class="col-6 text-end">
                    <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/digital/daily/exam/free-one')}}">Back</a>&nbsp;&nbsp;
                </div>
              </div>

              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                     
                      
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($examResult as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user->user_code }}</td>
                            <td> {{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}</td>
                            <td>{{ $user->user_email }}</td>

                        </tr>

                        @php ($j++)
                    @endforeach
                   
                  </tbody>
                </table>

                <br>
                <h3>Revision Result</h3>
                <div class="table-responsive">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Revision Count</th>
                     
                      
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @php ($tot = 0)
                    @foreach($revisionResult as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user['userCode'] }}</td>
                            <td> {{ $user['userName'] }}</td>
                            <td>{{ $user['userMobile'] }}</td>
                            <td>{{ $user['userEmail'] }}</td>
                            <td>{{ $user['examCount'] }}</td>

                        </tr>
                        @php ($tot = floatval($tot) + floatval($user['examCount']))
                        @php ($j++)
                    @endforeach

                        <tr>
                            <td></td>
                            <td></td>
                            <td> </td>
                            <td></td>
                            <td>Total</td>
                            <td>{{ $tot }}</td>

                        </tr>
                   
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