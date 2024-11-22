@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plans</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Subscribed Users</h6>
                </div>
                @php($plnCode = base64_encode($planCode))
                <?php $dwnUrl  = url('/')."/school-v2/plan/subscribe/download/".$plnCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/subscribe/view/one')}}">Back</a>
                </div>
              </div>

              <br>


              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Plan Name : {{$planName}} </label> <br>
                </div>
                <div class="col-6 text-end">
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                  <label style="font-size: 18px;"> Total Users : <span style="font-size: 70px">{{$totalCount}} </span></label> <br>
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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">PAYMENT CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REGISTER NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ORDER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">DATE</th>
                      
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($payments as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>Code : {{ $user->user_code }}<br>
                                Name : {{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}<br>
                                {{ $user->user_email }}</td>
                            <td>District :{{ $user->user_district }}<br>
                                State    :{{ $user->user_state }}</td>
                            <td>Package   :{{ $user->pack_code }}<br>
                                Amount    : {{ $user->plan_amount }}<br>
                                Type      : {{ $user->payment_type }}<br>
                                Coupon    : {{ $user->coupon_code }}<br>
                                NetAmount : {{ $user->net_amount }}
                            </td>
                            <td>Order Id  : {{ $user->order_id }}<br>
                                Payment Id: {{ $user->payment_id }}<br>
                                Signature : {{ $user->payment_signature }}<br>
                                Status    : {{ $user->payment_status }}
                            </td>
                            <td>{{ $user->register_no }}</td>
                            <td>{{ $user->created_at }}</td>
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
            window.location.href = "<?php echo url('/'); ?>/school-v2/schedule/result/individual/" + plan + "/" + exam + "/" + code;
        }

       
        
    });
}); 
</script>
@stop