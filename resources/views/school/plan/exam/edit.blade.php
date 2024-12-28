@extends('layouts.school')
@section('styles')  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Based Exam View</h6>
                </div>
                <div class="col-6 text-end">
                   <?php $dwnUrl  = url('/')."/school/plan/exam/view/three/".$planCode; ?>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Plan Name : {{$planName}} </label> <br>
                  <label style="font-size: 18px;"> Subscribe End Date : {{$planSubscribeDate}} </label> 
                </div>
                <div class="col-6 text-end">
                  <label style="font-size: 18px;"> Plan Start Date : {{ $planStartDate}} </label> <br>
                  <label style="font-size: 18px;"> Plan End Date : {{$planEndDate}} </label> <br>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "exam_form" method = "POST" action = "{{url('school/plan/exam/update')}}">
                 <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="examId" value="{{ $exams['id'] }}"> 
                <input type="hidden" name="planCode" value="{{ $planCode }}">   
                <input type="hidden" name="examType" value="{{ $exams['type'] }}">     
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id="exam_code" name="exam_code">
                              <option value = "-">--Select--</option>
                              <?php
                                $stringValue = "";
                                foreach($examCodes as $exCode)
                                {
                                    if($exams['type'] == "DAILY"){

                                        if($exams['code'] == $exCode->daily_code){
                                            $stringValue .= "<option value ='".$exCode->daily_code."' selected>";
                                            $stringValue .= $exCode->daily_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->daily_code."' >";
                                            $stringValue .= $exCode->daily_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                    }
                                    else if($exams['type'] == "MODEL"){
                                        if($exams['code'] == $exCode->model_code){
                                            $stringValue .= "<option value ='".$exCode->model_code."' selected>";
                                            $stringValue .= $exCode->model_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->model_code."' >";
                                            $stringValue .= $exCode->model_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                    }
                                    else if($exams['type'] == "ONLINE"){
                                        if($exams['code'] == $exCode->online_code){
                                            $stringValue .= "<option value ='".$exCode->online_code."' selected>";
                                            $stringValue .= $exCode->online_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->online_code."' >";
                                            $stringValue .= $exCode->online_code."-".$exCode->exam_name. "-" . $exCode->set_name.  "</option>";
                                        }
                                    }
                                }

                                echo $stringValue;
                            ?>                   
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Name</label>
                        <div class="mb-3">
                          <input type="text" class="form-control " id="exam_name" name="exam_name" placeholder="Enter Exam Name" value = "{{$exams['name']}}" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label for = "sub_title">Sub Title</label>
                        <div class="mb-3">
                          <textarea class="form-control" id="sub_title" name="sub_title" placeholder="" rows="2" style = "font-size:16px;">
                              {!! $exams['subTitle'] !!}
                          </textarea> 
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Subject</label>
                        <div class="mb-3">
                           <select  class="form-control" id="subject_code" name="subject_code" >
                            <?php
                                $stringValue = "";
                                foreach($subDetail as $sub)
                                {
                                    if($exams['subjectCode'] == $sub->subject_code){

                                          $stringValue .= "<option value ='".$sub->subject_code."' selected>";
                                          $stringValue .= $sub->subject_code."-".$sub->subject_name. "</option>";
                                    }
                                    else {
                                          $stringValue .= "<option value ='".$sub->subject_code."'>";
                                          $stringValue .= $sub->subject_code."-".$sub->subject_name. "</option>";
                                    }
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control " id="exam_date" name="exam_date"  value = "{{$exams['examDate']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Time</label>
                        <div class="mb-3">
                           <input type="text" class="form-control " id="exam_time" name="exam_time" value = "{{$exams['examTime']}}" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Publish Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control " id="publish_date" name="publish_date" placeholder="YYYY-MM-DD" value = "{{$exams['publishDate']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Publish Time</label>
                        <div class="mb-3">
                           <input type="text" class="form-control " id="publish_time" name="publish_time" placeholder="YYYY-MM-DD" value = "{{$exams['publishTime']}}" />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam End Time (Minutes)</label>
                        <div class="mb-3">
                           <input type="number" class="form-control " id="exam_end_time" name="exam_end_time" placeholder="" value = "{{$exams['endTime']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Delay Exam Store Result</label>
                        <div class="mb-3">
                           <select  class="form-control" id="delay_exam_store_result" name="delay_exam_store_result" >
                            <?php
                                $stringValue = "";
                                if($exams['delayResult'] == 1){
                                    $stringValue .= "<option value ='1' selected>True</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>True</option>";
                                }

                                if($exams['delayResult'] == 0){
                                    $stringValue .= "<option value ='0' selected>False</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>False</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Retest Allow Status</label>
                        <div class="mb-3">
                           <select  class="form-control" id="retest_allow_status" name="retest_allow_status" >
                            <?php
                                $stringValue = "";
                                if($exams['retestStatus'] == 1){
                                    $stringValue .= "<option value ='1' selected>True</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>True</option>";
                                }

                                if($exams['retestStatus'] == 0){
                                    $stringValue .= "<option value ='0' selected>False</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>False</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Missed Alert Message Status</label>
                        <div class="mb-3">
                           <select  class="form-control" id="missed_message_alert_status" name="missed_message_alert_status" >
                            <?php
                                $stringValue = "";
                                if($exams['missedMsgStatus'] == 1){
                                    $stringValue .= "<option value ='1' selected>True</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>True</option>";
                                }

                                if($exams['missedMsgStatus'] == 0){
                                    $stringValue .= "<option value ='0' selected>False</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>False</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Missed Alert Message</label>
                        <div class="mb-3">
                            <input type="text" class="form-control " id="missed_message_alert_message" name="missed_message_alert_message" placeholder="" value = "{{$exams['missedMsg']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Shuffle Question</label>
                        <div class="mb-3">
                           <select  class="form-control" id="shuffle_question" name="shuffle_question" >
                            <?php
                                $stringValue = "";
                                if($exams['suffleQuestion'] == 1){
                                    $stringValue .= "<option value ='1' selected>True</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>True</option>";
                                }

                                if($exams['suffleQuestion'] == 0){
                                    $stringValue .= "<option value ='0' selected>False</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>False</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Leader Board View Action Name</label>
                        <div class="mb-3">
                          <input type="text" class="form-control " id="leader_board_action_name" name="leader_board_action_name" placeholder="" value = "{{$exams['leaderBoardAction']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Star Count</label>
                        <div class="mb-3">
                           <input type="number" class="form-control " id="star_count" name="star_count" placeholder="" value = "{{$exams['starCount']}}" />
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Status</label>
                        <div class="mb-3">
                           <select  class="form-control" id="exam_status" name="exam_status" >
                            <?php
                                $stringValue = "";
                                if($exams['status'] == 1){
                                    $stringValue .= "<option value ='1' selected>Active</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>Active</option>";
                                }

                                if($exams['status'] == 0){
                                    $stringValue .= "<option value ='0' selected>Inactive</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>Inactive</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        
                    </div>
                </div>

               
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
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
<script src="//cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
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
    CKEDITOR.replace( 'sub_title', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'sub_title_tamil', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

    $('#exam_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    $('#exam_time').datetimepicker({
        format: 'HH:mm:ss'
    });

    $('#publish_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    $('#publish_time').datetimepicker({
        format: 'HH:mm:ss'
    });
  
  $("#exam_form").validate({
          rules: {                      
              exam_code     : "required",
              exam_name     : "required",
              subject_code  : "required",
              exam_date     : "required",
              exam_time     : "required",
              publish_date  : "required",
              publish_time  : "required",
              exam_end_time : "required",
              delay_exam_store_result : "required",
              retest_allow_status : "required",
              missed_message_alert_status : "required",
              missed_message_alert_message : "required",
              leader_board_action_name : "required",
              star_count     : "required",
              exam_status    : "required",
          },                    
          messages: {
              exam_code     : "Exam Code is required",
              exam_name     : "Exam Name is required",
              subject_code  : "Subject is required",
              exam_date     : "Exam Date is required",
              exam_time     : "Exam Time is required",
              publish_date  : "Publish Date is required",
              publish_time  : "Publish Time is required",
              exam_end_time : "Exam End Time is required",
              delay_exam_store_result : "Delay Result is required",
              retest_allow_status : "Retest Allow Status is required",
              missed_message_alert_status : "Missed Message Status required",
              missed_message_alert_message : "Missed Message is required",
              leader_board_action_name : "Leader Board Action Name is required",
              star_count     : "Star Count is required",
              exam_status    : "Exam Status is required",
                            
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {
              
            var z =[];
            z = checkData();
            if(z[0] == 0)
            {
                iziToast.question({
                  timeout: 20000,
                  close: false,
                  overlay: true,
                  displayMode: 'once',
                  id: 'exam',
                  zindex: 999,
                  title: 'Plan Exam Edit',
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
          }
      });

}); 
</script>
@stop