@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Work From Home</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Work Allocation</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school-v2/wfh/allocate/view/one')}}">View</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/wfh/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "gn_form" method = "POST" action = "{{url('school-v2/wfh/allocate/store')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token"  value="{{ csrf_token() }}" />
                
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Remote User</label>
                        <div class="mb-3">
                          <select class="form-control" id= "user_name" name = "user_name">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($remoteStaff as $cat)
                                <option value = '{{$cat->user_code}}'>{{$cat->user_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_code" name = "exam_code">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_name" name = "exam_name">
                        </div>
                    </div>
                </div>
               
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Allocated Status </label>
                        <div class="mb-3">
                          <select class="form-control" id= "al_status" name = "al_status">
                             <option value = '1'>ALLOCATED</option>
                             <option value = '2'>COMPLETED</option>
                             <option value = '3'>STOP</option>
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
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."'});
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{

  

  $("#gn_form").validate({
          rules: {                      
              user_name : "required",
              exam_code : "required",
              exam_name : "required",
          },                    
          messages: {
              user_name  : "User is Empty",
              exam_code  : "Exam Code is Empty",
              exam_name  : "Exam Name is Empty",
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
                id: 'General Subject Entry',
                zindex: 999,
                title: 'Hey',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');

                        $("#ch_name").val($("#ch_code option:selected").text());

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