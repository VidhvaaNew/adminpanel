@extends('layouts.school_new')
@section('styles')  
    <style type="text/css">
      td {font-size: 14px;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Accounts</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">RazorPay Transaction Users</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/accounts/razor/one')}}">Back</a>
                </div>
              </div>

              <br>

              
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User</th> 
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Plan </th> 
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">E-Mail</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Net Amount</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Method</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                     
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                   
                    
                    @php ($j = 1)
                    @foreach($razorData as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user['userCode'] }} <br>
                                {{ $user['userName'] }}
                            </td>
                            <td>{{ $user['planCode'] }} <br>
                                {{ $user['planName'] }}
                            </td>
                            <td>{{ $user['email'] }}<br>
                               {{ $user['contact'] }}</td>
                            <td> Order Id: {{ $user['orderId'] }}<br>
                              Payment Id : {{ $user['payId'] }}
                            <td>{{ $user['amount'] }}<br>
                            <br>{{ $user['currency'] }}</td>
                            <td>{{ $user['method'] }}</td>
                            <td>{{ $user['payDate'] }}</td>
                            <td>@if($user['status'] == "captured")
                                    <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                                @elseif ($user['status'] == "failed")
                                    <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                @endif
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
 

@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/schedule/result/individual/" + plan + "/" + exam + "/" + code;
        }

       
        
    });
}); 
</script>
@stop