@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">All Plan Open Users</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Open</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/user/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form id = "paid_form" role="form" method = "GET" action = "{{url('aspirant/enquiry/all/add')}}">
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Mobile No</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="98xxx xxxxx" id = "user_mobile" name = "user_mobile" style="font-size: 25px;">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Coupn Code</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" id = "coupon_code" name = "coupon_code">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Options </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_duration" name = "plan_duration">
                             <option value = 'NONE' selected>NONE</option>
                             <option value = 'ONE_MONTH'>ONE MONTH (30 DAYS) -150</option>
                             <option value = 'THREE_MONTH'>THREE MONTH 90 DAYS) -400</option>
                             <option value = 'SIX_MONTH'>SIX MONTH (180 DAYS) -700</option>
                             <option value = 'ONE_YEAR'>ONE YEAR-1200</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                             <option value = ''>-----Select Plan-----</option>
                             @foreach($plans as $sub)
                                <option value = '{{$sub->plan_code}}'>{{$sub->plan_name}} - {{$sub->plan_amount}} - {{$sub->sub_title}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Amount</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="" id = "plan_amount" name = "plan_amount" value = "100">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Payment Mode</label>
                        <div class="mb-3">
                          <select class="form-control" id= "pay_mode" name = "pay_mode">
                             <option value = ''>-----Select -----</option>
                             <option value = 'GPAY'>GPAY</option>
                             <option value = 'RAZORPAY'>RAZORPAY</option>
                             <option value = 'PAYTIM'>PAYTM</option>
                             <option value = 'WORLDLINE'>WORLDLINE</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Bank Transaction Id</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="" id = "payment_id" name = "payment_id" >
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>PassWord</label>
                        <div class="mb-3">
                          <input type="password" class="form-control" placeholder="" id = "user_pwd" name = "user_pwd" >
                        </div>
                    </div>
                </div>


                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.js"></script>
<?php
  if(session()->has('Result'))
  {
      $result  = session('Result');
      $status  = $result['Status'];
      $message = $result['Message'];
      if($status)
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.success({
                  title: 'OK',
                  position: 'center',
                  backgroundColor: '#cb0c9f',
                  titleColor: '#ffffff',
                  messageColor: '#ffffff',
                  message: '".$message."',
              });
          });
          </script>";
      }
      else 
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.error({
                  title: 'Error!',
                  position: 'center',
                  message: '".$message."',
              });
          });
          </script>";
      }
      session()->forget('result');
  }
?>
<script>
$(document).ready(function() 
{

  $(document).on('change', '#plan_code', function(e){
   
      var plCode  = $("#plan_code option:selected").text();
      var plCode1 = $("#plan_code option:selected").val();
      var ctCode = $('#cat_code').val();
     
      if(plCode1 != 'PLA202110D48')
      {
       
        var amounts = plCode.split("-");
        $('#plan_amount').val(amounts[1]);

      }
      else
      {
          var plDuration = $("#plan_duration option:selected").text();
          var amounts = plDuration.split("-");
          $('#plan_amount').val(amounts[1]);
      }
  });

   //TO RENDER COUPON CODE FOR PARTICULAR USER
   $("#user_mobile").keyup(function() {
        var userMobile = $("#user_mobile").val();
        $.ajax({
            url: '/aspirant/getuser-coupon',
            method: 'POST',
            data: { userMobile: userMobile, _token: '{{ csrf_token() }}' },
            success: function(response) {
              $('#coupon_code').val(response);
            },
            error: function(response){
              console.log(response);
            }
        });
    });

   $.validator.addMethod("noSpace", function(value, element) { 
      return value.indexOf(" ") < 0 && value != ""; 
    }, "No space please and don't leave it empty");

  $("#paid_form").validate({
          rules: {                      
              user_mobile  : {
                 required: true,
                 noSpace: true
              },
              plan_code    : "required",
              plan_amount  : "required",
              pay_mode     : "required",
              payment_id   : "required",
              user_pwd     : "required",

          },                    
          messages: {
              user_mobile  : "Mobile No is Empty",
              plan_code    : "Plan is Empty",
              plan_amount  : "Plan Amount is Empty",
              pay_mode     : "Payment Mode is Empty",
              payment_id   : "Bank Transaction Id is Empty",
              user_pwd     : "Password is Empty"
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {

              iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Hey',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');

                        
                    

                        form.submit();
                       
             
                    }, true],
                    ['<button>NO</button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
             
                    }],
                ],
                onClosing: function(instance, toast, closedBy){
                    console.info('Closing | closedBy: ' + closedBy);
                },
                onClosed: function(instance, toast, closedBy){
                    console.info('Closed | closedBy: ' + closedBy);
                }
            });
          }
      });

      function hasWhiteSpace(s) {
        console.log("Index :" + s.indexOf(' '));
        return s.indexOf(' ') >= 0;
      }

}); 
</script>
@stop