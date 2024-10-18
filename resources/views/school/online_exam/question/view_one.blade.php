@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Online Exam Question</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">View Question</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school/online/question/entry')}}">Add Question</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/online/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form id = "daily_form" role="form" method = "GET" action = "{{url('school/online/question/view/two')}}">
                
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
                </div>
                <div class="row">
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
                        <label>Medium</label>
                        <div class="mb-3">
                          <select class="form-control" id= "language_code" name = "language_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($languages as $sub)
                                <option value = '{{$sub->language_code}}'>{{$sub->language_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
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
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_code" name = "exam_code">
                              <option value = ''>-----Select-----</option>
                             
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

  $(document).on('change', '#language_code', function(e){
      var exCode = $('#standard_code').val();
      var ctCode = $('#board_code').val();
      var lnCode = $(this).val();
      var grCode = $('#group_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
            url:"{{url('school/getOnlineCodes')}}",
              type: 'GET',
              data:{'board_code':ctCode, 'standard_code':exCode, 'language_code':lnCode, 'group_code':grCode},
             
              success: function( data ){
                 $('#exam_code').empty();
                 $('#exam_code').html(data);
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

  $(document).on('change', '#group_code', function(e){
      var exCode = $('#standard_code').val();
      var ctCode = $('#board_code').val();
      var lnCode = $('#language_code').val();
      var grCode = $(this).val();

      if(exCode != '-' && ctCode != '-')
      {
        //alert(exCode + "--" + ctCode + "--" + lnCode + "--" + grCode);
        jQuery.ajax({
            url:"{{url('school/getOnlineCodes')}}",
              type: 'GET',
              data:{'board_code':ctCode, 'standard_code':exCode, 'language_code':lnCode, 'group_code':grCode},
             
              success: function( data ){
                 $('#exam_code').empty();
                 $('#exam_code').html(data);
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
              standard_code : "required"
          },                    
          messages: {
              board_code    : "Category code is Empty",
              standard_code : "Sub Category is Empty"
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