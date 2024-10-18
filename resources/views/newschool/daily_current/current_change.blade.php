@extends('layouts.school_new')
@section('styles')
    <style type = "text/css">
        table, th, td {font-size:13px;}
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Current Affairs</h6>
</nav>
@stop
@section('content')

    <!-- Your code here-->
    <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-6 d-flex align-items-center">
              <h6 class="mb-0">Current Affairs Details</h6>
            </div>
          
            <div class="col-6 text-end">
              <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/daily/current/entry')}}">Add Current Affairs</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
            </div>
          </div>

          <br>

        </div>
        <div class="card-body px-4 pt-2 pb-2">
          <!-- Add your data --> 
               <form id="id_mat_form" class="user" action="{{url('school-v2/daily/current/status-update')}}" method="post" >
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">
                <input type="hidden" name="cur_code"   value="{{ $curCode }}">
                
               <div class="form-group row">

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Password</label>
                    <input type="password" class="form-control form-control-user" id="pass_word" name="pass_word" >
                  </div>


                </div>

                 <hr>
                <div class="form-group row" style = "margin-bottom:6px;">
                  <div class="col-sm-12 col-xl-4 col-md-4 mb-3 mb-sm-0">
                      <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_submit">
                        Change Status
                        </a>
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                    
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                       
                  </div>
                </div>


                
              </form>
           
           <!-- End Form -->
            
        </div>
        </div>
    </div>

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    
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
    
   
    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        if($("#pass_word").val() == "")
        {
            iziToast.error({ title: 'Error!', position: 'center', message: "please Enter Password..."});
            return false;
        }

        iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Daily Current Affairs ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
                        $('#id_mat_form').submit();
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
        
        
        
    });
        
 });
</script>
@stop
@stop