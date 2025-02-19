@extends('layouts.aspirant')
@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">FaceBook Enquiry</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('aspirant/facebook/enquiry/list')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Plan Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                              @foreach($Enquiries as $cat)
                                <option value = '{{$cat->plan_code}}'>{{$cat->plan_code}} - {{$cat->plan_name}} - {{$cat->sub_title}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Date</label>
                        <div class="mb-3">
                        <input type="text" class="form-control datepicker" id="date" name="date" placeholder="Select Date">
                        </div>
                    </div>
                  </div>

                    <div class="row">
                    <div class="col-4">
                        <label>From Time</label>
                        <div class="mb-3">
                          <input type="text" class="form-control timepicker" placeholder="Hour:Minutes:Seconds" id = "from_time" name = "from_time">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>To Time</label>
                        <div class="mb-3">
                          <input type="text" class="form-control timepicker" placeholder="Hour:Minutes:Seconds" id = "to_time" name = "to_time">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Message Data</label>
                        <div class="mb-3">
                          <select class="form-control" id= "msg_data" name = "msg_data">
                              @foreach($messageDetails as $val)
                                <option value = '{{$val->msg_data}}'>{{$val->msg_data}}</option>
                              @endforeach
                          </select>
                        </div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>

$(document).ready(function() 
{

  $("#paid_form").validate({
          rules: {                      
              page_type  : "required",
              pass_word  : "required"
          },                    
          messages: {
              page_type  : "Page Type is Empty",
              pass_word  : "Password is Empty"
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


document.addEventListener("DOMContentLoaded", function() {
    flatpickr(".datepicker", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "F j, Y",
      allowInput: true,
      defaultDate: null,
      position: "auto center",
      locale: {
        firstDayOfWeek: 1 // Monday as first day
      }
    });

     // Time picker
     flatpickr(".timepicker", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "H:i",
        time_24hr: true,
        defaultHour: 12,
        defaultMinute: 0
    });
  });
</script>
@stop