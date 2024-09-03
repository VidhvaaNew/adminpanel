@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">
  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Push Notification</h6> </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
      </div>
    </div>

    @if(isset($Result))
    <div id="notification-message" class="alert {{ $Result['status'] ? 'alert-success' : 'alert-danger' }}">
        {{ $Result['status'] ? 'Success: ' . $Result['successMessage'] : 'Failure: ' . $Result['failureMessage'] }}
    </div>
    @endif

  </div>

  <div class="card-body px-4 pt-2 pb-2">
  <form role="form" id="paid_form" method = "POST" action = "{{url('digital/push_notification/send')}}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
    <div class="row">
      <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Title</label>
            <div class="mb-3">
              <input type = "text" class="form-control" id= "ny_title" name = "ny_title" value = "" />
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>NY Type</label>
            <div class="mb-3">
              <select class="form-control" id= "ny_type" name = "ny_type">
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

              <input type = "text" class="form-control" id= "ny_type" name = "ny_type" value = "" />

            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>NY Key</label>
            <div class="mb-3">
            <input type = "text" class="form-control" id= "ny_key" name = "ny_key" value = "" />
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Exam Type</label>
            <div class="mb-3">

              <select class="form-control" id= "ex_type" name = "ex_type">
                  <option value = ''>-----Select Category-----</option>
                  <option value = 'daily'>DAILY TASK</option>
                  <option value = 'model'>MODEL EXAM</option>
                  <option value = 'online'>ONLINE EXAM</option>
                  <option value = 'schedule'>SCHEDULE EXAM</option>
                  <option value = '-'>NONE</option>
              </select>
            </div>
        </div>
    </div>

              <input type = "text" class="form-control" id= "ex_type" name = "ex_type" value = "" />
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-12 col-md-12 col-lg-12">
            <label>Mobile Numbers (separated By Comma)</label>
            <div class="mb-3">
              <textarea class="form-control" id= "mobile_nos" name = "mobile_nos" ></textarea>
            </div>
        </div>
    </div>
    <div class="row">
    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
        <label for="message">Your Message</label>

        <textarea name="message" id="message" class="form-control"></textarea>
    </div>
    </div>


        <textarea name="message" id="message" class="form-control" rows="5"></textarea>
    </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Password</label>
            <div class="mb-3">
              <input type = "password" class="form-control" id= "pass_word" name = "pass_word" />
            </div>
        </div>
    </div>
    <hr>
    <div class="row">
        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" 
                                  crossorigin="anonymous" referrerpolicy="no-referrer"> </script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
$(document).ready(function() 
{
 
  
  $("#paid_form").validate({
    rules: {         
        ny_title   : "required",             
        ny_type    : "required",             
        ny_key     : "required",             
        ex_type    : "required",             
        mobile_nos : "required",
        pass_word  : "required"
    },                    
    messages: {
        ny_title    : "Title is Empty",    
        ny_type     : "Type is Empty",    
        ny_key      : "Key is Empty",    
        ex_type     : "Exam Type is Empty",    
        mobile_nos  : "Mobile Numbers are Empty",
        pass_word   : "Password is Empty"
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
          onClosing: function(instance, toast, closedBy){ console.info('Closing | closedBy: ' + closedBy); },
          onClosed: function(instance, toast, closedBy){ console.info('Closed | closedBy: ' + closedBy); }
        });
      }
  });

  
}); 
</script>

<script>
    $(document).ready(function() {
        var notification = $('#notification-message');

        if (notification.length) {
            notification.fadeIn('slow', function() {
                setTimeout(function() {
                    notification.fadeOut('slow');
                }, 3000); // Adjust the time (in milliseconds) as needed
            });
        }
    });
</script>

@stop