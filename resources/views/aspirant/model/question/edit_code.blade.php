@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Model Exam</h6>
</nav>
@stop
@section('content')

<?<?php 
    
    $catCode = $scheduleExams->ct_code;
    $exCode  = $scheduleExams->ex_code;
    $exName  = $scheduleExams->mq_name;
    $mqDate  = $scheduleExams->mq_date;
    $mqTime  = $scheduleExams->mq_time;
    $totQues = $scheduleExams->total_question;

?>
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Model Exam Code Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/model/code/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "POST" action = "{{url('aspirant/model/code/update')}}">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}" />
                <input type="hidden" name="exam_code" id = "exam_code" value="{{ $scheduleCode }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($category as $cat)
                                @if($cat->ct_code == $catCode)
                                  <option value = '{{$cat->ct_code}}' selected>{{$cat->ct_name}}</option>
                                @else
                                  <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                                @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                              <option value = ''>-----Select Sub Category-----</option>
                              @foreach($subCategory as $sub)
                                @if($sub->ex_code == $exCode)
                                  <option value = '{{$sub->ex_code}}' selected>{{$sub->ex_name}}</option>
                                @else
                                  <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                                @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Enter Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_name" name = "exam_name" value = "{{$exName}}">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Date </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "mq_date" name = "mq_date" value = "{{$mqDate}}">
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Time </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "mq_time" name = "mq_time" value = "{{$mqTime}}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Total Questions </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "total_question" name = "total_question" value = "{{$totQues}}">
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
  $(document).on('change', '#cat_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#cat_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
            url:"{{url('aspirant/get-exam')}}",
              type: 'GET',
              data:{'cat_code':ctCode},
             
              success: function( data ){
                 $('#ex_code').empty();
                 $('#ex_code').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
      }
  });

  $("#sh_form").validate({
          rules: {                      
              cat_code  : "required",
              ex_code   : "required",
              exam_code : "required",
              exam_name : "required",
              mq_date   : "required",
              mq_time   : "required",
              total_question: "required"
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              exam_code : "Exam Code is Empty",
              exam_name : "Exam Name is Empty",
              mq_date   : "Exam Date is required",
              mq_time   : "Exam Time is required",
              total_question : "Total Question is required"
              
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