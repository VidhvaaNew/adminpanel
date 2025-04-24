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
                  <h6 class="mb-0">Exam Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/aspirant/plan/exam/view/two?cat_code=".$ctCode."&ex_code=".$exCode."&plan_code=".$planCode; ?>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "exam_form" method = "POST" action = "{{url('aspirant/plan/exam/update')}}">
                 <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="examId" value="{{ $exams['id'] }}"> 
                <input type="hidden" name="planCode" value="{{ $planCode }}">   
                <input type="hidden" name="examType" value="{{ $exams['type'] }}">     
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id="exam_code" name="exam_code">
                              <?php
                                $stringValue = "";
                                foreach($examCodes as $exCode)
                                {
                                    if($exams['type'] == "DAILY"){

                                        if($exams['code'] == $exCode->dy_code){
                                            $stringValue .= "<option value ='".$exCode->dy_code."' selected>".$exCode->dy_code."-".$exCode->dy_name."</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->dy_code."' >".$exCode->dy_code."-".$exCode->dy_name."</option>";
                                        }
                                    }
                                    else if($exams['type'] == "MODEL"){
                                        if($exams['code'] == $exCode->mq_code){
                                            $stringValue .= "<option value ='".$exCode->mq_code."' selected>".$exCode->mq_code ."-".$exCode->mq_name."</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->mq_code."'>".$exCode->mq_code."-".$exCode->mq_name."</option>";
                                        }
                                    }
                                    else if($exams['type'] == "ONLINE"){
                                        if($exams['code'] == $exCode->on_code){
                                            $stringValue .= "<option value ='".$exCode->on_code."' selected>".$exCode->on_code ."-". $exCode->on_name."</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->on_code."'>".$exCode->on_code ."-". $exCode->on_name."</option>";
                                        }
                                    }
                                    else if($exams['type'] == "SCHEDULE"){
                                        if($exams['code'] == $exCode->sh_code){
                                            $stringValue .= "<option value ='".$exCode->sh_code."' selected>".$exCode->sh_code ."-". $exCode->exam_name."-".$exCode->exam_name."</option>";
                                        }
                                        else {
                                            $stringValue .= "<option value ='".$exCode->sh_code."'>".$exCode->sh_code ."-". $exCode->exam_name."-".$exCode->exam_name."</option>";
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
                        <label for = "sub_title">Sub Title Tamil</label>
                        <div class="mb-3">
                          <textarea class="form-control" id="sub_title_tamil" name="sub_title_tamil" placeholder="" rows="2" style = "font-size:16px;">
                              {!! $exams['subTitleTamil'] !!}
                          </textarea> 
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
                        <label>Publish Status</label>
                        <div class="mb-3">
                          <select  class="form-control" id="publish_status" name="publish_status" >
                            <?php
                                $stringValue = "";
                                if($exams['publishStatus'] == 1){
                                    $stringValue .= "<option value ='1' selected>Publish</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>Publish</option>";
                                }

                                if($exams['publishStatus'] == 0){
                                    $stringValue .= "<option value ='0' selected>UnPublish</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>UnPublish</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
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
                        <label>Question Count</label>
                        <div class="mb-3">
                          <input type="number" class="form-control " id="question_count" name="question_count" placeholder="" value = "{{$exams['questionCount']}}" />
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Language-pair</label>
                        <div class="mb-3">
                           <select class="form-control" id="language_pair" name="language_pair" >
                            <?php
                                $stringValue = "";
                                if($exams['languagePair'] == "LN01-LN02"){
                                    $stringValue .= "<option value ='LN01-LN02' selected>TAMIL-ENGLISH</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='LN01-LN02'>TAMIL-ENGLISH</option>";
                                }

                                if($exams['languagePair'] == "LN01-LN01"){
                                    $stringValue .= "<option value ='LN01-LN01' selected>TAMIL-TAMIL</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='LN01-LN01'>TAMIL-TAMIL</option>";
                                }

                                if($exams['languagePair'] == "LN02-LN02"){
                                    $stringValue .= "<option value ='LN02-LN02' selected>ENGLISH-ENGLISH</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='LN02-LN02'>ENGLISH-ENGLISH</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Activity Restart</label>
                        <div class="mb-3">
                           <select class="form-control" id="activity_restart" name="activity_restart" >
                                <option value ='1' >RESTART</option>
                                <option value ='0' selected>STOP</option>         
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <label>Online / Model / daily Show Status</label>
                        <div class="mb-3">
                           <select class="form-control" id="exam_status" name="exam_status" >
                            <?php
                                $stringValue = "";
                                if($exams['newStatus'] == "1"){
                                    $stringValue .= "<option value ='1' selected>SHOW</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='1'>SHOW</option>";
                                }

                                if($exams['newStatus'] == "0"){
                                    $stringValue .= "<option value ='0' selected>HIDE</option>";
                                }
                                else {
                                    $stringValue .= "<option value ='0'>HIDE</option>";
                                }

                                echo $stringValue;
                            ?>            
                            </select>
                        </div>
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
<script src="{{asset('ckeditor/ckeditor.js')}}"></script>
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
              question_count : "required",
          },                    
          messages: {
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
              question_count : "Question Count is required",
              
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




   function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
      
        if(CKEDITOR.instances['sub_title'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Sub Title";
        }
        
        if(CKEDITOR.instances['sub_title_tamil'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Tamil Sub Title ";
        }
        
        return z;
    }

 
}); 
</script>
@stop