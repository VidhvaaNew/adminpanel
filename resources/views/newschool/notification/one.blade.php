@extends('layouts.school_new')
@section('styles')  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.css">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Notification</h6>
</nav>
@stop
@section('content')


<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Send Notification</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "ny_form" method = "POST" action = "{{url('school-v2/notification/send/two')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-4">
                        <label>User Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "note_cate" name = "note_cate">
                              <option value = ''>-----Select Category-----</option>
                              <option value = 'ALL'>ALL</option>
                              <option value = 'GUEST'>GUEST</option>
                              <option value = 'PAID'>PAID</option>
                              <option value = 'ALL_EXCEPT_PLAN'>ALL_EXCEPT_PLAN</option>
                              <option value = 'PLAN_ONLY'>PLAN_ONLY</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Notification Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "note_type" name = "note_type">
                              <option value = ''>-----Select Category-----</option>
                              <option value = 'dashboard'>DASHBOARD</option>
                              <option value = 'exam_schedule'>EXAM SCHEDULE</option>
                              <option value = 'model_exam'>MODEL EXAM</option>
                              <option value = 'live_online_exam'>ONLINE EXAM</option>
                              <option value = 'daily_task'>DAILY task</option>
                              <option value = 'leaderboard_list'>Leader Board List</option>
                              <option value = 'daily_current_affairs'>Daily Current Affairs</option>
                              <option value = 'web_browser'>WebSite Redirect</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_type" name = "exam_type">
                              <option value = ''>-----Select Category-----</option>
                              <option value = 'daily'>DAILY TASK</option>
                              <option value = 'model'>MODEL EXAM</option>
                              <option value = 'online'>ONLINE EXAM</option>
                              <option value = 'schedule'>SCHEDULE EXAM</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-8">
                        <label>Website Url</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "web_url" name = "web_url" style="color:black;" placeholder="">
                        </div>
                    </div>
                </div>



                 <div class="row">
                    <div class="col-4">
                        <label>Plan Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                              <option value = ''>-----Select Plan-----</option>
                             @foreach($planDetail as $plan)
                                <option value = "{{$plan->plan_code}}">{{$plan->plan_code}} -- {{$plan->plan_name}} -- {{$plan->plan_amount}}</option>
                             @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-4">
                      
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Background</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "back_color" name = "back_color" style="color:black;" placeholder="">
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Text Color</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "text_color" name = "text_color" style="color:black;" placeholder="">
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Open Direct</label>
                        <div class="mb-3">
                          <select class="form-control" id= "open_direct" name = "open_direct">
                              <option value = '0'>NO</option>
                              <option value = '1'>YES</option>
                          </select>
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-4">
                        <label>Starting User Id</label>
                        <div class="mb-3">
                          <input type = "number" class="form-control" id= "user_id" name = "user_id" placeholder="">
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Users Count</label>
                        <div class="mb-3">
                          <input type = "number" class="form-control" id= "user_count" name = "user_count" placeholder="">
                        </div>
                    </div>
                </div>

                <hr>

                <div class="row">
                    <div class="col-4">
                        <label>Notification ID</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "note_key" name = "note_key" placeholder="Maximin 10 Characters">
                        </div>
                    </div>
                </div>

               

                <div class="row">
                    <div class="col-4">
                        <label>Notification Title</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "note_title" name = "note_title" placeholder="Maximin 50 Characters">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Notification Content</label>
                        <div class="mb-3">
                          <textarea class="form-control" id= "note_content" name = "note_content" placeholder="Maximin Two Rows" rows = "5">Dear <username>,Enter your Temporary  Registration Number :<regnumber> Exam Date : {{date('d-m-Y')}} Exam Time: 06.45 P.M</textarea> 
                        </div>
                    </div>
                    <div class="col-4">
                        <label>Notification HTML Content</label>
                        <div class="mb-3">
                          <textarea class="form-control" id= "note_content_html" name = "note_content_html" placeholder="Maximin Two Rows" rows = "5">Dear <username>,<br>Enter your Temporary <br> Registration Number :<b><big><regnumber></big></b> <br> Exam Date : <b><big>{{date('d-m-Y')}}</big></b> <br> Exam Time: <b><big>06.45 P.M</big></b>
                          </textarea> 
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
<script src="https://cdn.jsdelivr.net/npm/spectrum-colorpicker2/dist/spectrum.min.js"></script>
<script>
$(document).ready(function() 
{
    $('#back_color, #text_color').spectrum({
              type: "component",
              showInput: true,
              showInitial: true
            });

    

    $("#ny_form").validate({
          rules: {                      
              note_cate : "required",
              note_type : "required",
              note_key  : "required",
              note_title : "required",
              note_content  : "required",
              note_content_html : "required",
          },                    
          messages: {
              note_cate : "Notification Category is Empty",
              note_type : "Notification Type is Empty",
              note_key  : "Notification Id is Empty",
              note_title : "Notification Title is Empty",
              note_content  : "Notification Content is Empty",
              note_content_html  : "Notification HTML Content is Empty",
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form, e) {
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