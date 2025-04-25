@extends('layouts.aspirant')
@section('styles')  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">
    <div class="card-header pb-0">
      <div class="row">
        <div class="col-6 d-flex align-items-center">
          <h6 class="mb-0">Production</h6>
        </div>
        <div class="col-6 text-end">
          <?php $dwnUrl  = url('/')."/aspirant/plan/dashboard"; ?>
          <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
        </div>
      </div>
    </div>

    <div class="card-body px-4 pt-2 pb-2">
      <form role="form" id = "exam_form" method = "POST" action = "{{url('aspirant/plan/question/same/move/two')}}">
        <input type="hidden" name="_token"   value="{{ csrf_token() }}">

        <div class="row">
            <!-- First Column -->
            <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                <div class="row">
                    <div class="col-12 col-sm-10 ">
                        <label>Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id="from_exam_type" name="from_exam_type">
                                <option value = "">---Select Type ---</option>
                                <option value = "ONLINE_EXAM">Online</option>
                                <option value = "SCHEDULE_EXAM">Schedule</option>
                                <option value = "DAILY_TASK">Model</option>
                                <option value = "MODEL_EXAM">Daily</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-10 ">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id="from_exam_code" name="from_exam_code">
                                       
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-10 ">
                        <label>Move Type</label>
                        <div class="mb-3">
                          <select class="form-control" id="move_type" name="move_type">
                                <option value = "all">ALL</option>
                                <option value = "append">APPEND</option>
                                <option value = "individual">Individual</option>
                          </select>
                        </div>
                    </div>
                </div> 
            </div>
            <!-- Second Column -->
            <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                 <div class="row">
                    <div class="col-12 col-sm-10 ">
                        <label>To Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id="to_exam_type" name="to_exam_type">
                                <option value = "">---Select Type ---</option>
                                <option value = "ONLINE_EXAM">Online</option>
                                <option value = "SCHEDULE_EXAM">Schedule</option>
                                <option value = "DAILY_TASK">Model</option>
                                <option value = "MODEL_EXAM">Daily</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-10 ">
                        <label>To Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id="to_exam_code" name="to_exam_code">
                                       
                          </select>
                        </div>
                    </div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script src="{{asset('ckeditor/ckeditor.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<?php
    if(session()->has('Result'))
    {
        $result  = session('Result');
        $status  = $result['Status'];
        $message = $result['Message'];
        if($status) {
            echo "<script>
            $(document).ready(function()  {
                iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff', messageColor: '#ffffff', message: '".$message."'});
            });
            </script>";
        }
        else  {
            echo "<script>
            $(document).ready(function()  {
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."', });
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{

    $(document).on('change', '#from_exam_type', function(e){
      e.preventDefault();
      var examType = $(this).val();
      if(examType == ""){
          izToast.warning({ title: 'Warning', message: "Please Select From Exam Type", position: 'topRight' });
      }

      jQuery.ajax({
          url:"{{url('aspirant/get-direct-exam-codes')}}",
          type: 'GET',
          data:{'exam_type':examType},
          success: function( data ){
             $('#from_exam_code').empty();
             $('#from_exam_code').html(data);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

    $(document).on('change', '#to_exam_type', function(e){
      e.preventDefault();
      var examType = $(this).val();
      if(examType == ""){
          izToast.warning({ title: 'Warning', message: "Please Select From Exam Type", position: 'topRight' });
      }

      jQuery.ajax({
          url:"{{url('aspirant/get-direct-exam-codes')}}",
          type: 'GET',
          data:{'exam_type':examType},
          success: function( data ){
             $('#to_exam_code').empty();
             $('#to_exam_code').html(data);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
    });
   
   $("#exam_form").validate({
          rules: {                      
              from_exam_type : "required",
              from_exam_code : "required",
              move_type      : "required",
              to_exam_type   : "required",
              to_exam_code   : "required",
          },                    
          messages: {
              from_exam_type : "From Exam Type is required",
              from_exam_code : "From Exam Code is required",
              move_type      : "Move Type is required",
              to_exam_type   : "To Exam Type is required",
              to_exam_code   : "To Exam Code is required", 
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
                  id: 'exam',
                  zindex: 999,
                  title: 'Plan Exam Add',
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