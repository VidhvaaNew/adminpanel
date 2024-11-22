@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Demo Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Add Code</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/demo/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form id = "daily_form" role="form" method = "POST" action = "{{url('school/demo/exam/store')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                 <div class="row">
                    <div class="col-4">
                        <label>Board</label>
                        <div class="mb-3">
                          <select class="form-control" id= "board_code" name = "board_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($board as $cat)
                                <option value = '{{$cat->board_code}}'>{{$cat->board_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Standard</label>
                        <div class="mb-3">
                          <select class="form-control" id= "standard_code" name = "standard_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($standard as $sub)
                                <option value = '{{$sub->standard_code}}'>{{$sub->standard_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                

                <div class="row">
                    <div class="col-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "language_code" name = "language_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($language as $sub)
                                <option value = '{{$sub->language_code}}'>{{$sub->language_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Group Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "group_code" name = "group_code">
                              <option value = ''>-----Select-----</option>
                             
                          </select>
                        </div>
                    </div>
                </div>

                

                <div class="row">
                    <div class="col-4">
                        <label>Subject Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "subject_code" name = "subject_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($subject as $sub)
                                <option value = '{{$sub->subject_code}}'>{{$sub->subject_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Demo Date </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "demo_date" name = "demo_date" >
                        </div>
                    </div>
                    <div class="col-4">
                        <label>exam Pattern </label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_pattern" name = "exam_pattern">
                              <option value = ''>-----Select-----</option>
                              <option value = 'OBJECTIVE' >OBJECTIVE</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Exam Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_name" name = "exam_name">
                        </div>
                    </div>
                </div>

                 <div class="row">
                    <div class="col-4">
                        <label>Set Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "set_name" name = "set_name">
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
  $('#demo_date').datetimepicker({
        format: 'YYYY-MM-DD ',
       
    });
  
  $(document).on('change', '#standard_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#board_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
            url:"{{url('school/getGroup')}}",
              type: 'GET',
              data:{'board_code':ctCode, 'standard_code':exCode},
             
              success: function( data ){
                 $('#group_code').empty();
                 $('#group_code').html(data);
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#group_codee').html("<option value='' selected>---Select Group---</option>");
          
      }
  });
  
  $("#daily_form").validate({
          rules: {                      
              board_code    : "required",
              standard_code : "required",
              language_code : "required",
              exam_code     : "required",
              exam_name     : "required",
          },                    
          messages: {
              board_code    : "Category code is Empty",
              standard_code : "Sub Category is Empty",
              exam_code : "Exam Code is Empty",
              exam_name : "Exam Name is Empty",
              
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