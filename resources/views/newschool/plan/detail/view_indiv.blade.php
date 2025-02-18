@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Details</h6>
                </div>
                
                <div class="col-6 text-end">
                <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/plan/detail/view')}}">Back</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="table-responsive">
                            <table class="table table-striped align-items-center mb-0">
                                <tr><th>Plan Code </th><td>{{$planDetail->plan_code}}</td></tr>
                                <tr><th>Plan Name </th><td>{{$planDetail->plan_name}}</td></tr>
                                <tr><th>Plan Amount </th><td>{{$planDetail->plan_amount}}</td></tr>
                                @if(!empty($planExamDetail))
                                    <tr><th>Plan Category </th><td>{{$planExamDetail->ct_code}}</td></tr>
                                    <tr><th>Plan Sub-category </th><td>{{$planExamDetail->ex_code}}</td></tr>
                                @else
                                    <tr><th>Plan Category </th><td></td></tr>
                                    <tr><th>Plan Sub-category </th><td></td></tr>
                                @endif
                                <tr><th>No.of.Days </th><td>{{$planDetail->no_of_days}}</td></tr>
                                <tr><th>Start Date </th><td>{{$planDetail->plan_start_date}}</td></tr>
                                <tr><th>End Date </th><td>{{$planDetail->plan_end_date}}</td></tr>
                                <tr><th>Subscribe Till Date </th><td>{{$planDetail->plan_subscribe_date}}</td></tr>
                                <tr><th>Plan Status </th><td>
                                    @if($planDetail->plan_status == "0")
                                        <b>Waiting for Approval</b>
                                    @elseif($planDetail->plan_status == "1")
                                        <b>Ready to publish</b>
                                    @elseif($planDetail->plan_status == "2")
                                        <b>Published</b>
                                    @elseif($planDetail->plan_status == "3")
                                        <b>Expired</b>
                                    @endif
                                </td></tr>
                                <tr style="background:#AED6F1;"><th><b>Exam</b> </th><td></td></tr>
                                <tr><th>Daily Task Exam </th><td>{{($planDetail->daily_exam_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Model Exam </th><td>{{($planDetail->model_exam_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Online Exam </th><td>{{($planDetail->online_exam_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Schedule Exam </th><td>{{($planDetail->schedule_exam_status == "1") ? "ACTIVE" : ""}}</td></tr>

                                <tr style="background:#AED6F1;"><th><b>Material</b> </th><td></td></tr>
                                <tr><th>Material Status </th><td>{{($planDetail->material_status == "1") ? "ACTIVE" : ""}}</td></tr>

                                <tr style="background:#AED6F1;"><th><b>Leader Board</b> </th><td></td></tr>
                                <tr><th>Result Status </th><td>{{$planDetail->result_status}}</td></tr>

                                <tr style="background:#AED6F1;"><th><b>Analytics</b> </th><td></td></tr>
                                <tr><th>Analytics Status </th><td>{{($planDetail->analytics_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Analytics Timer Status </th><td>{{($planDetail->analytics_timer_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Analytics Timer Seconds </th><td>{{$planDetail->analytics_timer_seconds}}</td></tr>
                                <tr><th>Explanation Status </th><td>{{($planDetail->explanation_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Feedback Status </th><td>{{($planDetail->feedback_status == "1") ? "ACTIVE" : ""}}</td></tr>

                                <tr style="background:#AED6F1;"><th><b>Portal</b> </th><td></td></tr>
                                <tr><th>Register No Open Delay(Mins) </th><td>{{$planDetail->exam_start_delay_minutes}}</td></tr>
                                <tr><th>Reg.No Screen Title </th><td>{{$planDetail->register_title}}</td></tr>
                                <tr><th>Reg.No Screen Sub Title </th><td>{{$planDetail->register_sub_title}}</td></tr>
                                <tr><th>Timer Info Status </th><td>{{($planDetail->timer_info_status == "1") ? "ACTIVE" : ""}}</td></tr>
                                <tr><th>Timer Info  </th><td>{{$planDetail->timer_info}}</td></tr>
                                <tr><th>Question Timer Instruction </th><td>{{$planDetail->question_timer_instruction}}</td></tr>

                                <tr style="background:#AED6F1;"><th><b>Plan Exam Schedule Screen</b> </th><td></td></tr>
                                <tr><th>Sub Title  </th><td>{{$planDetail->sub_title}}</td></tr>
                                <tr><th>Sub Title Size </th><td>{{$planDetail->sub_title_size}}</td></tr>
                                <tr><th>Sub Title Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->sub_title_color}};"></div></td></tr>
                                <tr><th>Title Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->title_color}};"></div></td></tr>
                                <tr><th>Background Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->back_color}};"></div></td></tr>
                                <tr><th>Title size   </th><td>{{$planDetail->title_size}}</td></tr>
                                <tr><th>Question Timer Instruction </th><td>
                                    {{$planDetail->question_timer_instruction}}</td></tr>

                                <tr><th>Tag One  </th><td>{{$planDetail->tag_one}}</td></tr>
                                <tr><th>Tag One Size </th><td>{{$planDetail->tag_one_size}}</td></tr>
                                <tr><th>Tag One Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->tag_one_color}};"></div></td></tr>
                                <tr><th>Tag One Text Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->tag_one_text_color}};"></div></td></tr>
                                <tr><th>Tag Two  </th><td>{{$planDetail->tag_two}}</td></tr>
                                <tr><th>Tag Two Size </th><td>{{$planDetail->tag_two_size}}</td></tr>
                                <tr><th>Tag Two Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->tag_two_color}};"></div></td></tr>
                                <tr><th>Tag Two Text Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->tag_two_text_color}};"></div></td></tr>

                                <tr><th>Plan Action Name  </th><td>{{$planDetail->plan_action_name}}</td></tr>
                                <tr><th>Plan Action Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->action_color}};"></div></td></tr>
                                <tr><th>Plan Action Text Size </th><td>{{$planDetail->action_text_size}}</td></tr>
                                <tr><th>Payment Action Name </th><td>{{$planDetail->payment_action_name}}</td></tr>
                                <tr><th>Payment Instruction </th><td>
                                    <div class="text-wrap" >{{$planDetail->payment_instruction}}</div></td></tr>
                                <tr><th>View Action Name </th><td>{{$planDetail->view_action_name}}</td></tr>
                                <tr><th>View Action Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->view_action_color}};"></div></td></tr>
                                <tr><th>View Action Text Color </th><td>
                                    <div style = "height: 30px; width: 30px; background: {{$planDetail->view_action_text_color}};"></div></td></tr>
                                <tr><th>Plan Icode </th><td>{{$planDetail->plan_icon}}</td></tr>
                            </table>
                        </div>
                    </div>

                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                        <div class="table-responsive">
                            <table class="table table-striped align-items-center mb-0">
                                <tr style="background:#AED6F1;"><th><b>Advertisement</b> </th><td></td></tr>
                                @foreach($planAdDetail as $ad)
                                <tr><th>Language </th><td>
                                    @if($ad->ln_code == "LN01")
                                        <b>Tamil</b>
                                    @elseif($ad->ln_code == "LN02")
                                        <b>English</b>
                                    @else
                                        {{$ad->ln_code}}
                                    @endif
                                </td></tr>
                                <tr><th>Payment Advertisement </th><td>{!! $ad->plan_detail !!}</td></tr>
                                <tr><th>View Detail Advertisement </th><td>{!! $ad->plan_image !!}</td></tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                </div>
              
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  
}); 
</script>
@stop