@extends('layouts.school_new')
@section('styles')  
     <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Demo Exam</h6>
</nav>
@stop
@section('content')

<?php 
    
    $exName  = $scheduleExams->dem_name;
    $dem_status  = $scheduleExams->dem_status;
    $ln_code  = $scheduleExams->ln_code;

?>
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Demo Exam Code Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/demo/code/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "POST" action = "{{url('school-v2/demo/code/update')}}">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}" />
                <input type="hidden" name="exam_code" id = "exam_code" value="{{ $scheduleCode }}" />
                

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Enter Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "dem_name" name = "dem_name" value = "{{$exName}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select Language </label>
                        <div class="mb-3">
                          <select  class="form-control" id= "ln_code" name = "ln_code" value = "">
                                <option value="LN01-LN02">TAMIL-ENGLISH</option>
                                <option value="LN01-LN01">TAMIL</option>
                                <option value="LN02-LN02">ENGLISH</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Status </label>
                        <div class="mb-3">
                          <select  class="form-control" id= "dem_status" name = "dem_status" value = "">
                                @if ($dem_status == 1)
                                    <option value="1" selected>ACTIVE</option>
                                @else
                                    <option value="1" >ACTIVE</option>
                                @endif
                                 @if ($dem_status == 2)
                                    <option value="2" selected>INACTIVE</option>
                                @else
                                    <option value="2" >INACTIVE</option>
                                @endif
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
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
  
    $('#exam_date').datetimepicker({
        format: 'YYYY-MM-DD',
    });

     $('#exam_time').datetimepicker({
        format: 'HH:mm:ss',
    });

   $("#sh_form").validate({
          rules: {                      
              dem_code  : "required",
              dem_name   : "required",
              ln_code : "required",
              dem_status : "required",
          },                    
          messages: {
              dem_code  : "Category code is Empty",
              dem_name   : "Exam Name is Empty",
              ln_code : "Language Code  is Empty",
              dem_status : "Status is Empty",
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