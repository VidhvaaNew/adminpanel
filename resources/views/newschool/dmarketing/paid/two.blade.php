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
                  <h6 class="mb-0">Enquired-Paid Users</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/digital/paid/one')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px">{{$totalCount}} </span></label> 
                </div>
              </div>
            </div>

            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0">{{$pageType}}</h6>
              <div class="row">
                <div class="col-12 d-flex align-items-center">
                  <label>Plan Name - {{$planName}}</label>
                </div>
              </div>
              <br>
              <div class="row">
                <div class="col-12 d-flex align-items-center">
                  <label>APP INSTALLED AND SUCCESSFUL PAYEMENT - 
                    <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i></label><br>
                  <label>APP IS NOT INSTALLED AND NOT SIGNUP - 
                    <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i></label><br>
                  <label>APP IS INSTALLED AND PENDING PLAN CREATION - 
                    <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                </div>
                
              </div>
              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Trans Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Father Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">School</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Payment Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Amount</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">DATE</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER CODE</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Reg No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">App Status</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @if($grStatus)
                        @foreach($payments as $user)
                            @if($user->user_mpin == "-")
                            <tr style="background:#EAF2F8 ">
                            @else
                            <tr>
                            @endif
                                <td>{{ $j }}</td>
                                <td>{{ $user->trans_id }}</td>
                                <td> {{ $user->user_name }}</td>
                                <td> {{ $user->user_dept }}</td>
                                <td>{{ $user->user_mobile }}</td>
                                <td>{{ $user->user_email }}</td>
                                <td>{{ $user->user_college }}</td>
                                <td>{{ $user->order_id }}</td>
                                <td>{{ $user->reply_id }}</td>
                                <td>{{ $user->plan_amount }}</td>
                                <td>{{ $user->pay_status }}</td>
                                <td>{{ $user->created_at }}</td>
                                <td>{{ $user->user_code }}</td>
                                <td>{{ $user->user_mpin }}</td>
                                <td>
                                  @if($user->register_no != "-" && $user->register_no != "")
                                    <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                                  @elseif ($user->register_no == "" && $user->user_mpin != "")
                                    <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                                  @elseif ($user->user_mpin == "" )
                                    <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                 
                                  @endif
                                </td>
                            </tr>

                            @php ($j++)
                        @endforeach
                      @else
                        @php ($j = 1)
                        @foreach($payments as $user)
                            @if($user['user_mpin'] == "-")
                            <tr style="background:#EAF2F8 ">
                            @else
                            <tr>
                            @endif
                                <td>{{ $j }}</td>
                                <td>{{ $user['trans_id'] }}</td>
                                <td> {{ $user['user_name'] }}</td>
                                <td>{{ $user['user_mobile'] }}</td>
                                <td>{{ $user['user_email'] }}</td>
                                <td>{{ $user['order_id'] }}</td>
                                <td>{{ $user['reply_id'] }}</td>
                                <td>{{ $user['plan_amount'] }}</td>
                                <td>{{ $user['pay_status'] }}</td>
                                <td>{{ $user['created_at'] }}</td>
                                <td>{{ $user['user_mpin'] }}</td>
                                <td>{{ $user['user_code'] }}</td>
                                <td>{{ $user['register_no'] }}</td>
                                <td>
                                  @if($user['pay_status'] == "PAID" ||  $user['pay_status'] == "captured" ||  $user['pay_status'] == "TXN_SUCCESS")
                                   @if($user['register_no'] != "-" && $user['register_no'] != "")
                                      <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                                    @elseif ($user['register_no'] == "" && $user['user_mpin'] != "")
                                      <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                                    @elseif ($user['user_mpin'] == "" )
                                      <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                    @endif
                                  @else
                                      <label>FAILURE</label>
                                  @endif
                                </td>
                            </tr>

                            @php ($j++)
                        @endforeach
                      @endif
                     
                    </tbody>
                  </table>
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