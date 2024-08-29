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
                  <h6 class="mb-0">Transaction Users</h6>
                </div>
                @php($plnCode = base64_encode($planCode))
                <?php $dwnUrl  = url('/')."/aspirant/accounts/transaction/download/".$plnCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/accounts/transaction/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                </div>
                <div class="col-6 text-end">
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User</th> 
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Net Amount</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Payment Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Signature</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($userDetails as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user->user_code }} <br>
                                {{ $user->user_name }} <br>
                                {{ $user->user_district }}<br>
                                {{ $user->user_state }}
                            </td>
                           
                            <td>{{ $user->user_mobile }}<br>
                            {{ $user->user_email }}</td>
                  
                            <td><span style="font-size: 18px;">{{ $user->net_amount }}</span><br>
                            {{ $user->payment_type }}</td>

                            <td> <div class="text-wrap" style="width: 200px;" > {{ $user->payment_id }}</div></td>
                            <td><div class="text-wrap" style="width: 200px;" >{{ $user->payment_signature }}</div></td>
                            <td>{{ $user->created_at }}</td>
                            <td>
                              @if($user->payment_status == "true")
                                <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                              @elseif ($user->payment_status == "false")
                                <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                              @elseif ($user->payment_status == "PENDING")
                                <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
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