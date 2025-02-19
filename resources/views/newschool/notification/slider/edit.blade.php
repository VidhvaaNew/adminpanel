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
                  <h6 class="mb-0">Slider Details</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/slider/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('school-v2/slider/update')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" id = "img_code"  name="img_code"  value="{{ $imgCode }}" />
                <input type="hidden" id = "exam_type" name="exam_type" value="-" />
                <div class="row">
                    <div class="col-6">
                        <div class="row">
                            <div class="col-8">
                                <label>Image Name</label>
                                <div class="mb-3">
                                  <input type = "text" class="form-control" id= "img_name" name = "img_name" value = "{{$slider->img_name}}">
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
                      <div class="col-12">
                        <label>Image Url</label>
                        <div class="mb-3">
                            <img src = "{{$slider->img_url}}" class="img-fluid" style="height: 150px;width:350px" alt="no Image" />
                        </div>
                      </div>
                    </div>
                </div>
              
                <div class="row">
                    <div class="col-4">
                        <label>Image Redirect</label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_action" name = "img_action">
                              <option value = ''>-----Select Action-----</option>
                              @if($slider->img_action == "1")
                                <option value = '1' selected>Yes</option>
                              @else
                                <option value = '1' >Yes</option>
                              @endif

                              @if($slider->img_action == "0")
                                <option value = '0' selected>No</option>
                              @else
                                <option value = '0' >No</option>
                              @endif
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Image Category </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_category" name = "img_category">
                             <option value = ''>-----Select Category-----</option>
                              @if($slider->img_category == "exam_schedule")
                                <option value = 'exam_schedule' selected>Exam Schedule</option>
                              @else
                                <option value = 'exam_schedule'>Exam Schedule</option>
                              @endif

                              @if($slider->img_category == "leaderboard")
                                <option value = 'leaderboard' selected>Leader Board Rank</option>
                              @else
                                <option value = 'leaderboard'>Leader Board Rank</option>
                              @endif

                              @if($slider->img_category == "leaderboard_list")
                                <option value = 'leaderboard_list' selected>Leader Board List</option>
                              @else
                                <option value = 'leaderboard_list'>Leader Board List</option>
                              @endif

                              @if($slider->img_category == "daily_task")
                                <option value = 'daily_task' selected>Daily Task</option>
                              @else
                                <option value = 'daily_task'>Daily Task</option>
                              @endif

                              @if($slider->img_category == "model_exam")
                                <option value = 'model_exam' selected>Model Exam</option>
                              @else
                                <option value = 'model_exam'>Model Exam</option>
                              @endif

                              @if($slider->img_category == "online_exam")
                                <option value = 'online_exam' selected>Model Exam</option>
                              @else
                                <option value = 'online_exam'>Model Exam</option>
                              @endif

                              @if($slider->img_category == "web_browser")
                                <option value = 'web_browser' selected>Web Browser</option>
                              @else
                                <option value = 'web_browser'>Web Browser</option>
                              @endif
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Image Type </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_type" name = "img_type">
                             <option value = ''>-----Select Category-----</option>

                              @if($slider->img_type == "online")
                                <option value = 'online' selected>ONLINE EXAM</option>
                              @else
                                <option value = 'online' >ONLINE EXAM</option>
                              @endif

                              @if($slider->img_type == "daily")
                                <option value = 'daily' selected>DAILY TASK</option>
                              @else
                                <option value = 'daily'>DAILY TASK</option>
                              @endif

                              @if($slider->img_type == "schedule")
                                <option value = 'schedule' selected>SCHEDULE EXAM</option>
                              @else
                                <option value = 'schedule'>SCHEDULE EXAM</option>
                              @endif

                              @if($slider->img_type == "model")
                                <option value = 'model' selected>Model EXAM</option>
                              @else
                                <option value = 'model'>Model EXAM</option>
                              @endif

                            
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                             <option value = ''>-----Select Plan-----</option>
                              @foreach($plans as $pl)
                                @if($slider->plan_code == $pl['plCode'])
                                  <option value = "{{$pl['plCode']}}" selected>{{$pl['plCode']}} - {{$pl['plName']}}</option>
                                @else
                                  <option value = "{{$pl['plCode']}}">{{$pl['plCode']}} - {{$pl['plName']}}</option>
                                @endif
                              @endforeach

                          </select>
                        </div>
                    </div>

                    <div class="col-4">
                        <label>Exam Date </label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_date" name = "exam_date">
                             <option value = ' '>-----Select Exam Date-----</option>
                             @foreach($examDates as $pl)
                                @if($slider->exam_date == $pl['exDate1'])
                                  <option value = "{{$pl['id']}}" selected>{{$pl['type']}}-{{$pl['name']}}-{{$pl['exDate']}}</option>
                                @else
                                  <option value = "{{$pl['id']}}">{{$pl['type']}}-{{$pl['name']}}-{{$pl['exDate']}}</option>
                                @endif
                              @endforeach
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
                                @if($slider->img_order == $i)
                                  <option value = '{{$i}}' selected>{{$i}}</option>
                                @else
                                  <option value = '{{$i}}'>{{$i}}</option>
                                @endif

                              @endfor
                          </select>
                        </div>
                    </div>

                   <div class="col-4">
                        <label>Image Status </label>
                        <div class="mb-3">
                          <select class="form-control" id= "img_status" name = "img_status">
                              @if($slider->img_status == "1")
                                <option value = '1' selected>ACTIVE</option>
                              @else
                                <option value = '1'>ACTIVE</option>
                              @endif

                              @if($slider->img_status == "0")
                                <option value = '0' selected>INACTIVE</option>
                              @else
                                <option value = '0'>INACTIVE</option>
                              @endif
                          </select>
                        </div>
                    </div>

                    
                </div>
                
                <hr>

                <div class="row">
                    <div class="col-4">
                        <label>Option </label>
                        <div class="mb-3">
                          <select class="form-control" id= "slider_type" name = "slider_type">
                              <option value = '1' selected>UPDATE</option>
                              <option value = '2'>DELETE</option>
                          </select>
                        </div>
                    </div>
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

  $(document).on('change', '#exam_date', function(e){
      var examDate = $("#exam_date option:selected").text();
      
      if(examDate != '-')
      {
          var array = examDate.split("-");
          
           $("#exam_type").val(array[0]);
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