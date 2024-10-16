@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Bank Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Bank Code Code Detail</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('qbank/bank/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "GET" action = "{{url('qbank/bank/view/two')}}">
                
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Year</label>
                        <div class="mb-3">
                          <select class="form-control" id= "bank_year" name = "bank_year">
                              <option value = ''>-----Select-----</option>
                              @for($i = 2017; $i <= 2040; $i++)
                                <option value = '{{$i}}'>{{$i}}</option>
                              @endfor
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Month</label>
                        <div class="mb-3">
                          <select class="form-control" id= "bank_month" name = "bank_month">
                              <option value = ''>-----Select-----</option>
                              @for($i = 1; $i <= 12; $i++)
                                <option value = '{{$i}}'>{{date("F", strtotime("$i/12/10"))}}</option>
                              @endfor
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Year</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                              <option value = 'LN01'>TAMIL</option>
                              <option value = 'LN02'>ENGLISH</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Subject</label>
                        <div class="mb-3">
                          <select class="form-control" id= "subject_code" name = "subject_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($subDetail as $sb)
                                <option value = '{{$sb->subject_code}}'>{{$sb->subject_code}} - {{$sb->subject_name}}</option>
                              @endforeach
                          </select>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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
    session()->forget('Result');
}
?>
<script>
$(document).ready(function() 
{
  
    $("#sh_form").validate({
      rules: {   
        bank_year    : "required",
        bank_month   : "required"
      },                    
      messages: {
        bank_year    : "Year is Empty",
        bank_month   : "Month is Empty"
      },
      highlight: function(element) {
          $(element).closest('.form-group').addClass('has-error');
      },
      unhighlight: function(element) {
          $(element).closest('.form-group').removeClass('has-error');
      },
      submitHandler: function(form) {
          e.preventDefault();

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
}); 
</script>
@stop