@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Slider Details</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Add New Slider</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/slider/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('school-v2/slider/store')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" id = "exam_type" name="exam_type" value="-" />
                <div class="row">
                    <div class="col-6">
                        <div class="row">
                            <div class="col-8">
                                <label>Image Name</label>
                                <div class="mb-3">
                                  <input type = "text" class="form-control" id= "img_name" name = "img_name" >
                                </div>
                            </div>
                            <div class="col-8">
                              <label>Change Image</label>
                              <div class="mb-3">
                                  <input type="file" class="form-control form-control-user" id="new_image" name="new_image" >
                              </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                      
                    </div>
                </div>
              
                <div class="row">
                    <div class="col-4">
                        <label>Image Redirect</label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_action" name = "img_action">
                              <option value = ''>-----Select Action-----</option>
                              <option value = '0' >No</option>
                              <option value = '1' >Yes</option>
                              
                             
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Image Category </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_category" name = "img_category">
                              <option value = ''>-----Select Category-----</option>
                              <option value = 'exam_schedule'>Exam Schedule</option>
                              <option value = 'leaderboard'>Leader Board Rank</option>
                              <option value = 'leaderboard_list'>Leader Board List</option>
                              
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Image Type </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_type" name = "img_type">
                             <option value = ''>-----Select Category-----</option>
                             <option value = 'online' >ONLINE EXAM</option>
                             <option value = 'daily'>DAILY TASK</option>
                             <option value = 'schedule'>SCHEDULE EXAM</option>
                          </select>
                        </div>
                    </div>
                </div>

               

              

                <div class="row">
                    <div class="col-4">
                        <label>Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                             <option value = '-'>-----Select Plan-----</option>
                          </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <label>Exam Date </label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_date" name = "exam_date">
                             <option value = '-'>-----Select Exam Date-----</option>
                          </select>
                        </div>
                    </div>
                     
                </div>

                <div class="row">
                  <div class="col-4">
                        <label>Image Order </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_order" name = "img_order">
                              @for($i = 1; $i <= 10; $i++)
                                 <option value = '{{$i}}'>{{$i}}</option>
                              @endfor
                          </select>
                        </div>
                    </div>
                   <div class="col-4">
                        <label>Image Status </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_status" name = "img_status">
                              <option value = '1'>ACTIVE</option>
                              <option value = '0'>INACTIVE</option>
                          </select>
                        </div>
                    </div>

                    
                </div>
                
                <hr>

                <div class="row">
                    <div class="col-4">
                        <label>Password </label>
                        <div class="mb-3">
                          <input type = "password" class="form-control" id= "slider_password" name = "slider_password" >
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
  $(document).on('change', '#img_category', function(e){
      var imgCat = $(this).val();
      //alert(imgCat);
      if(imgCat == ""){
        //iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Please select Category"});
        return false;
      }

      if(imgCat == "leaderboard")
      {
          jQuery.ajax({
            url:"{{ url('/school-v2/schedule/result/getPlan') }}",
            type: 'GET',
            data:{'cat_code':'', 'ex_code':'', 'ex_type':'all'},
            success: function( data ){
              //alert(data);
               $('#plan_code').empty();
               $('#plan_code').html(data);
               
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
      }
      else {
        $('#plan_code').empty();
        $('#plan_code').html("<option value =''> No Plans Added </option>");
      }
      
  });

  $(document).on('change', '#plan_code', function(e){
      var planCode = $(this).val();
      

      if(planCode != '-')
      {
        jQuery.ajax({
            url:"{{ url('/aspirant/schedule/result/getExamDates') }}",
              type: 'GET',
              data:{'plan_code':planCode},
             
              success: function( data ){
                //alert(data);
                 $('#exam_date').empty();
                 $('#exam_date').html(data);
                 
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

  $(document).on('change', '#exam_date', function(e){
      var examDate = $("#exam_date option:selected").text();
      
      if(examDate != '-')
      {
          var array = examDate.split("-");
          
           $("#exam_type").val(array[0]);
      }
      
  });

  $("#paid_form").validate({
          rules: {                      
              img_name     : "required",
              img_action   : "required",
              img_category : "required",
              img_type     : "required",
              img_status   : "required",
              slider_type  : "required",
              slider_password  : "required"
          },                    
          messages: {
              img_name     : "Slider Name is Empty",
              img_action   : "Slider Action is Empty",
              img_category : "Slider Category is Empty",
              img_type     : "Slider Type is Empty",
              img_status   : "Slider Status is Empty",
              slider_type  : "Slider Type is Empty",
              slider_password  : "Slider Password is Empty"
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {

              //alert( $('#plan_code').val() + "---" +  $('#exam_date').val() + "---" +  $('#exam_type').val() + "--" + $('#img_category').val());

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