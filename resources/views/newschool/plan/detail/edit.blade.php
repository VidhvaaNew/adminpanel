@extends('layouts.school_new')
@section('styles')  
    <style>
       
    </style>  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.css">
@stop
@section('content')
    <!-- Your code here-->
    <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-6 d-flex align-items-center">
              <h6 class="mb-0">Plan Entry</h6>
            </div>
          
            <div class="col-6 text-end">
              <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/plan/detail/view')}}">View</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Back</a>
            </div>
          </div>

          <br>

        </div>
        <div class="card-body px-4 pt-2 pb-2">
            <!-- Add your data --> 
            <form id="id_plan_form" class="user" action="{{url('school-v2/plan/detail/update')}}" method="post">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">      
                <input type="hidden" name="planCode" value="{{ $planDetail->plan_code }}">          
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Name</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="plan_name" name="plan_name" 
                                value = "{{$planDetail->plan_name}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Amount</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="plan_amount" name="plan_amount" 
                                value = "{{$planDetail->plan_amount}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan GST(%)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="plan_gst" name="plan_gst" value = "{{$planDetail->plan_gst}}" /></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Type</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="plan_type" name="plan_type" >
                                <option value="">--------Select Plan Type-------</option>     
                                @if($planDetail->plan_duration == "day")                       
                                    <option value="day" selected>Daily</option>   
                                @else
                                   <option value="day">Daily</option>    
                                @endif        
                                @if($planDetail->plan_duration == "week")                       
                                    <option value="week" selected>Weekly</option>   
                                @else
                                   <option value="week">Weekly</option>    
                                @endif    
                                @if($planDetail->plan_duration == "month")                       
                                    <option value="month" selected>Monthly</option>   
                                @else
                                   <option value="month">Monthly</option>    
                                @endif 
                                @if($planDetail->plan_duration == "year")                       
                                    <option value="year" selected>Yearly</option>   
                                @else
                                   <option value="year">Yearly</option>    
                                @endif                                                                    
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Start Date </label>
                        <div class="mb-3"> <input type="text" class="form-control " id="start_date" name="start_date" 
                            value = "{{$planDetail->plan_start_date}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>End Date</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="end_date" name="end_date" 
                            value = "{{$planDetail->plan_end_date}}" /></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Subscription Date</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="subscribe_date" name="subscribe_date" 
                            value = "{{$planDetail->plan_subscribe_date}}"/></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Subscription Time</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="subscribe_time" name="subscribe_time" 
                            value = "{{date('H:i:s', strtotime($planDetail->plan_subscribe_date))}}"/></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Plan Duration(Days)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="plan_days" name="plan_days" 
                            value = "{{$planDetail->no_of_days}}" /></div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Category</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="examcategory_code" name="examcategory_code" >
                                <option value="">--------Select Exam Category-------</option>  
                                @foreach($examCategories as $examCategory)
                                    @if($examCategory->ct_code == $ctCode)
                                        <option value ='{{$examCategory->ct_code}}' selected>{{$examCategory->ct_name}}</option>
                                    @else
                                        <option value ='{{$examCategory->ct_code}}' >{{$examCategory->ct_name}}</option>
                                    @endif
                                @endforeach                         
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="examsubcategory_code" name="examsubcategory_code" >
                                <option value="">--------Select Sub Category-------</option>  
                                @foreach($subCategories as $examCategory)
                                    @if($examCategory->ex_code == $exCode)
                                        <option value ='{{$examCategory->ex_code}}' selected>{{$examCategory->ex_name}}</option>
                                    @else
                                        <option value ='{{$examCategory->ex_code}}'>{{$examCategory->ex_name}}</option>
                                    @endif
                                @endforeach                        
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                       
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Online Exam Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->online_exam_status == "1" )
                                 <input type="checkbox" id="online_exam_status" name="online_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" checked/>   
                            @else
                                <input type="checkbox" id="online_exam_status" name="online_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" />  
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Live Exam Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->live_exam_status == "1" )
                                <input type="checkbox" id="live_exam_status" name="live_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" checked />
                            @else
                                <input type="checkbox" id="live_exam_status" name="live_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger"/>
                            @endif
                            
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Model Exam Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->model_exam_status == "1" )
                                  <input type="checkbox" id="model_exam_status" name="model_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" checked />
                            @else
                                 <input type="checkbox" id="model_exam_status" name="model_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger"/>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Daily Task Exam Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->daily_exam_status == "1" )
                                  <input type="checkbox" id="daily_exam_status" name="daily_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" checked/> 
                            @else
                                 <input type="checkbox" id="daily_exam_status" name="daily_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger"/>
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Schedule Exam Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->schedule_exam_status == "1" )
                                 <input type="checkbox" id="schedule_exam_status" name="schedule_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger" checked /> 
                            @else
                                <input type="checkbox" id="schedule_exam_status" name="schedule_exam_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="danger"/>  
                            @endif
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-2 col-lg-2">
                       <label>Material Status</label>
                        <div class="mb-3 form-check form-switch"> 
                            @if($planDetail->material_status == "1" )
                                <input type="checkbox" id="material_status" name="material_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="primary" checked/>
                            @else
                                <input type="checkbox" id="material_status" name="material_status" data-size="md" data-toggle="toggle" data-on="Enabled" data-off="Disabled" data-onstyle="success" data-offstyle="primary"/>
                            @endif
                            
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Discount Type</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="discount_type" name="discount_type" >
                                @if($planDetail->discount_type == "0" )
                                     <option value="0" selected>None</option>
                                @else
                                     <option value="0" >None</option>
                                @endif
                                @if($planDetail->discount_type == "1" )
                                     <option value="1" selected>Amount</option>
                                @else
                                     <option value="1">Amount</option>
                                @endif
                                @if($planDetail->discount_type == "2" )
                                     <option value="2" selected>Percentage</option>
                                @else
                                     <option value="2">Percentage</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4" id = "dis_val">
                        <label>Discount Value</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="discount_value" name="discount_value" 
                            value = "{{$planDetail->discount_value}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Offer Type</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="offer_type" name="offer_type" >
                                @if($planDetail->offer_type == "0" )
                                     <option value="0" selected>None</option>
                                @else
                                     <option value="0" >None</option>
                                @endif
                                @if($planDetail->offer_type == "1" )
                                     <option value="1" selected>Amount</option>
                                @else
                                     <option value="1">Amount</option>
                                @endif
                                @if($planDetail->offer_type == "2" )
                                     <option value="2" selected>Percentage</option>
                                @else
                                     <option value="2">Percentage</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4" id = "off_val">
                        <label>Offer Value</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="offer_value" name="offer_value" 
                                value = "{{$planDetail->offer_value}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Reg.No Portal Open Delay (Minutes)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="exam_delay_minutes" name="exam_delay_minutes" 
                            value = "{{$planDetail->exam_start_delay_minutes}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Register No Screen Title</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="register_title" name="register_title" 
                                value = "{{$planDetail->register_title}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Register No Screen Sub Title</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="register_sub_title" name="register_sub_title" 
                            value = "{{$planDetail->register_sub_title}}" /></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Analytics Status</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="analytics_status" name="analytics_status" >
                                @if($planDetail->analytics_status == "1" )
                                     <option value="1" selected>Show</option>
                                @else
                                     <option value="1">Show</option>
                                @endif
                                @if($planDetail->analytics_status == "0" )
                                     <option value="0" selected>Hide</option>
                                @else
                                     <option value="0">Hide</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Explanation Status</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="explanation_status" name="explanation_status" >
                                @if($planDetail->explanation_status == "1" )
                                     <option value="1" selected>Show</option>
                                @else
                                     <option value="1">Show</option>
                                @endif
                                @if($planDetail->explanation_status == "0" )
                                     <option value="0" selected>Hide</option>
                                @else
                                     <option value="0">Hide</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Feedback Status (default - hide)</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="feedback_status" name="feedback_status" >
                                @if($planDetail->feedback_status == "1" )
                                     <option value="1" selected>Show</option>
                                @else
                                     <option value="1">Show</option>
                                @endif
                                @if($planDetail->feedback_status == "0" )
                                     <option value="0" selected>Hide</option>
                                @else
                                     <option value="0">Hide</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Analytics Timer Status (default - hide)</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="analytics_timer_status" name="analytics_timer_status" >
                                @if($planDetail->analytics_timer_status == "1" )
                                     <option value="1" selected>Show</option>
                                @else
                                     <option value="1">Show</option>
                                @endif
                                @if($planDetail->analytics_timer_status == "0" )
                                     <option value="0" selected>Hide</option>
                                @else
                                     <option value="0">Hide</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Analytics Timer Seconds (default - 0)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="analytics_timer_seconds" name="analytics_timer_seconds" 
                            value = "{{$planDetail->analytics_timer_seconds}}" /></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Time Info Status</label>
                        <div class="mb-3"> 
                            <select  class="form-control" id="timer_info_status" name="timer_info_status" >
                                @if($planDetail->timer_info_status == "1" )
                                     <option value="1" selected>Show</option>
                                @else
                                     <option value="1">Show</option>
                                @endif
                                @if($planDetail->timer_info_status == "0" )
                                     <option value="0" selected>Hide</option>
                                @else
                                     <option value="0">Hide</option>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Timer Info</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="timer_info" name="timer_info" 
                            value = "{{$planDetail->timer_info}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Payment Action Name</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="payment_action_name" name="payment_action_name" 
                           value = "{{$planDetail->payment_action_name}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Payment Instruction</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="payment_instruction" name="payment_instruction" 
                            value = "{{$planDetail->payment_instruction}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Question Timer Instruction</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="question_timer_instruction" name="question_timer_instruction" 
                            value = "{{$planDetail->question_timer_instruction}}" /></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Title Color (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="title_color" name="title_color" 
                            value = "{{$planDetail->title_color}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Title Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="title_size" name="title_size"
                            value = "{{$planDetail->title_size}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Title (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="sub_title" name="sub_title" 
                            value = "{{$planDetail->sub_title}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Title Color (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="sub_title_color" name="sub_title_color"
                            value = "{{$planDetail->sub_title_color}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                         <label>Sub Title Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="sub_title_size" name="sub_title_size"
                            value = "{{$planDetail->sub_title_size}}" /></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>View Action Name (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="view_action_name" name="view_action_name"
                            value = "{{$planDetail->view_action_name}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>View Action Text Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="view_action_text_size" name="view_action_text_size"
                            value = "{{$planDetail->view_action_text_size}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                         <label>View Action Color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="view_action_color" name="view_action_color"
                            value = "{{$planDetail->view_action_color}}" /></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Background Color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="back_color" name="back_color"
                            value = "{{$planDetail->back_color}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Action Text Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="action_text_size" name="action_text_size"
                            value = "{{$planDetail->action_text_size}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                         <label>Action Color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="action_color" name="action_color"
                            value = "{{$planDetail->action_color}}" /></div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-12 col-lg-12">
                        <label>Icon Url</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="plan_icon" name="plan_icon"
                            value = "{{$planDetail->plan_icon}}" /></div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Tag 1 (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_one" name="tag_one"
                            value = "{{$planDetail->tag_one}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                        <label>Tag 1 Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_one_size" name="tag_one_size"
                            value = "{{$planDetail->tag_one_size}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                         <label>Tag 1 Color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_one_color" name="tag_one_color"
                            value = "{{$planDetail->tag_one_color}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                        <label>Tag 1 text color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_one_text_color" name="tag_one_text_color"
                            value = "{{$planDetail->tag_one_text_color}}" /></div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Tag 2 (Android)</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_two" name="tag_two"
                            value = "{{$planDetail->tag_two}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                        <label>Tag 2 Size</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_two_size" name="tag_two_size"
                            value = "{{$planDetail->tag_two_size}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                         <label>Tag 2 Color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_two_color" name="tag_two_color"
                            value = "{{$planDetail->tag_two_color}}" /></div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-2">
                        <label>Tag 1 text color</label>
                        <div class="mb-3"> <input type="text" class="form-control " id="tag_two_text_color" name="tag_two_text_color"
                            value = "{{$planDetail->tag_two_text_color}}" /></div>
                    </div>
                </div>
                
                <hr>
                <div class="form-group row" style = "margin-bottom:6px;">
                    <div class="col-sm-12 col-xl-4 col-md-4"></div>
                    <div class="col-sm-12 col-xl-4 col-md-4 mb-3 mb-sm-0">
                        <button type="submit" class="btn btn-primary btn-user btn-block" id="btn_submit">
                            Submit
                        </button>
                    </div>
                    <div class="col-sm-12 col-xl-4 col-md-4"></div>
                </div>
            </form>
            <!-- End Form -->
            
        </div>
        </div>
    </div>




    
@stop
@section('scripts')
    
    <script src="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/js/bootstrap4-toggle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.js"></script>
    <script src="https://cdn.ckeditor.com/4.16.0/standard/ckeditor.js" type="text/javascript"></script>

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
    
<script type="text/javascript">
$(document).ready(function() 
{
    
    $('#off_val').hide();
    $('#dis_val').hide();
           
    $('#start_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });

    $('#end_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    $('#subscribe_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    $('#subscribe_time').datetimepicker({
        format: 'HH:mm:ss'
    });

    $(document).on('dp.change', '#start_date', function(e) {                
        $('#end_date').data('DateTimePicker').minDate(e.date);
    });

   

    $(document).on('change', '#discount_type', function(e){
        var dis_typ = $(this).val();
        if($.trim(dis_typ) != '0')
        {
            $('#dis_val').show();
        }
        else
        {
            $('#dis_val').hide();
        }
    });

    $(document).on('change', '#offer_type', function(e){
        var off_typ = $(this).val();
        if($.trim(off_typ) != '0')
        {
            $('#dis_val').show();
        }
        else
        {
            $('#dis_val').hide();
        }
    });

    $('#title_color, #view_action_color, #back_color, #action_color, #tag_one_color, #tag_one_text_color, #tag_two_color, #tag_two_text_color, #sub_title_color').spectrum({
      type: "component",
      showInput: true,
      showInitial: true
    });

    $(document).on('change', '#examcategory_code', function(e){
        var cat_code = $(this).val();
        //alert(cat_code);
        if($.trim(cat_code) != '')
        {
            $.ajaxSetup({
                headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
            });
            
            $.ajax({
                url: '<?php echo url("school-v2/get-exam");?>',
                type: 'GET',
                data: {'cat_code':cat_code},
                success: function(data){
                    $('#examsubcategory_code').html(data);
                },
                error: function (xhr, b, c) {
                    
                    console.log('xhr=' + xhr + ' b=' + b + ' c=' + c);
                }
            });
        }
        else{
            $('#examsubcategory_code').html("<option value='' selected>---Select Exam---</option>");
            swal("Cancelled", "Select Exam Category...", "error");
        }
    });

    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        var z =[];
        z = checkData();
        
        if(z[0] == 0)
        {
            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'New Plan Creation ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        $('#id_plan_form').submit();
             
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
        else 
        {
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
        }
        
        
        
        
    });

    /*$("#id_plan_form").validate({
          rules: {                      
                plan_name            : "required",
                plan_amount          : "required",
                plan_type            : "required",
                plan_days            : "sometimes|integer",
                start_date           : "required",
                end_date             : "required",
                subscribe_date       : "required",
                subscribe_time       : "required",
                examcategory_code    : "required",
                examsubcategory_code : "required",
                online_exam_status   : "sometimes",
                model_exam_status    : "sometimes",
                daily_exam_status    : "sometimes",
                schedule_exam_status : "sometimes"
               
          },                    
          messages: {
                plan_name: "The required to enter plan name",
                plan_amount: "The required to enter plan amount",
                plan_type: "The required to enter plan type",
                plan_days: "The required to enter plan days",
                start_date: "Please Chapter Name (English)",
                end_date: "Please Chapter Name (Tamil)",
                examcategory_code: "Please Select Part",
                examsubcategory_code: "Please Select Part",
                online_exam_status: "Please Select Part",
                model_exam_status: "Please Select Part",
                daily_exam_status: "Please Select Part",
                schedule_exam_status: "Please Select Part"
          },
          highlight: function(element) {
              $(element).closest('.form-control').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-control').removeClass('has-error');
          },
          submitHandler: function(form) {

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
    });*/


    function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
      
        if($("#plan_name").val() == "")
        {
            z[0] = 1;
            z[1] = "Plan Name is Empty";
        }
        
        if($("#plan_amount").val() == "")
        {
            z[0] = 1;
            z[1] = "Plan Amount is Empty";
        }

        if($("#plan_type").val() == "")
        {
            z[0] = 1;
            z[1] = "Plan Type is Empty";
        }

        if($("#plan_days").val() == "")
        {
            z[0] = 1;
            z[1] = "No. of Days is Empty";
        }

        if($("#start_date").val() == "")
        {
            z[0] = 1;
            z[1] = "Start Date is Empty";
        }

        if($("#end_date").val() == "")
        {
            z[0] = 1;
            z[1] = "End Date is Empty";
        }

        if($("#subscribe_date").val() == "")
        {
            z[0] = 1;
            z[1] = "Subscription Date is Empty";
        }

        if($("#subscribe_time").val() == "")
        {
            z[0] = 1;
            z[1] = "Subscription Time is Empty";
        }

        if($("#examcategory_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Exam Category";
        }

        if($("#examsubcategory_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Exam Sub Category";
        }

        if($("#examsubcategory_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Exam Sub Category";
        }

        if($("#register_title").val() == "")
        {
            z[0] = 1;
            z[1] = "Register No Portal Title is Empty";
        }

        if($("#register_sub_title").val() == "")
        {
            z[0] = 1;
            z[1] = "Register No Portal Sub Title is Empty";
        }

        if($("#timer_info_status").val() == "")
        {
            z[0] = 1;
            z[1] = "Timer info is Empty";
        }

        if($("#payment_instruction").val() == "")
        {
            z[0] = 1;
            z[1] = "Payment Instruction is Empty";
        }

        if($("#payment_action_name").val() == "")
        {
            z[0] = 1;
            z[1] = "Payment Action Name is Empty";
        }

        if($("#question_timer_instruction").val() == "")
        {
            z[0] = 1;
            z[1] = "Question Timer Instruction is Empty";
        }

        if($("#exam_delay_minutes").val() == "")
        {
            z[0] = 1;
            z[1] = "Question Timer Instruction is Empty";
        }

        if($("#sub_title").val() == "")
        {
            z[0] = 1;
            z[1] = "Sub Title is Empty";
        }

        if($("#sub_title_size").val() == "")
        {
            z[0] = 1;
            z[1] = "Sub Title Size is Empty";
        }

        if($("#sub_title_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Sub Title Color is Empty";
        }

        if($("#title_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Title Color is Empty";
        }

        if($("#title_size").val() == "")
        {
            z[0] = 1;
            z[1] = "Title Size is Empty";
        }

        if($("#view_action_name").val() == "")
        {
            z[0] = 1;
            z[1] = "View Action Name is Empty";
        }

        if($("#view_action_color").val() == "")
        {
            z[0] = 1;
            z[1] = "View Action Color is Empty";
        }

        if($("#back_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Background Color is Empty";
        }

        if($("#action_text_size").val() == "")
        {
            z[0] = 1;
            z[1] = "Action Text Size is Empty";
        }

        if($("#action_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Action Color is Empty";
        }

        if($("#tag_one").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag One is Empty";
        }

        if($("#tag_one_size").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag One Size is Empty";
        }

        if($("#tag_one_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag One Color is Empty";
        }

        if($("#tag_one_text_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag One Text Color is Empty";
        }

        if($("#tag_two").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag Two is Empty";
        }

        if($("#tag_two_size").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag Two Size is Empty";
        }

        if($("#tag_two_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag Two Color is Empty";
        }

        if($("#tag_two_text_color").val() == "")
        {
            z[0] = 1;
            z[1] = "Tag Two Text Color is Empty";
        }
        
        return z;
    }

   
});
</script>
@stop