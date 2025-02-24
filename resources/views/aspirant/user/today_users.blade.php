@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Today Users List</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Today Users List ({{ date('Y-m-d')}})</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('aspirant/user/today/download')}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/user/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">OTP</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Disctrict</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Organization</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subscription</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @php ($j = 1)
                    @foreach($userDetail as $user)
                      <?php 
                        //$obj = array_column($userPlan, null, 'ucode')[$user->user_code] ?? false;
                        $sValue = $user->user_code;
                        $uPlans = array_filter($userPlan, function ($obj) use ($sValue) {
                          return $obj['ucode'] == $sValue;
                        });
                      ?>

                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user->user_code }}</td>
                            <td>{{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}</td>
                            <td>{{ $user->user_email }}</td>
                            <td>{{ $user->user_otp }}</td>
                            <td>{{ $user->user_type }}</td>
                            <td>{{ $user->user_district }}</td>
                            <td>{{ $user->user_state }}</td>
                            <td>{{ $user->user_organization }}</td>
                            <td>{{ $user->created_at }}</td>
                            <td>
                              <?php 
                                if(!empty($uPlans)){
                                  foreach($uPlans as $up){
                                    $obj = array_column($planDetail, null, 'pcode')[$up['pcode']] ?? false;
                                    echo $up['pcode']."-".$obj['pname']."<br>";
                                  }
                                }
                              ?>

                            </td>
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
    

    
  </script>
@stop