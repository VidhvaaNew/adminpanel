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
                  <h6 class="mb-0">App Not Installed Users</h6>
                </div>
                <div class="col-6 text-end">
                @if($type == 'support')
                <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/support/dashboard') }}?type={{$type}}">Back</a>
                @else
                <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/digital/dashboard') }}?type={{$type}}">Back</a>
                @endif
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('aspirant/appnotinstalled/users/list')}}?type={{$type}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Category</label>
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
                        <label>Payment Status</label>
                        <div class="mb-3">
                          <select class="form-control" id= "payment_status" name = "payment_status">
                              <option value = ''>-----Select Payment Status-----</option>
                              <option value = 'captured'>Captured</option>
                              <option value = 'failed'>Failed</option>
                              <!-- <option value = 'created'>Created</option> -->
                          </select>
                        </div>
                    </div>
                </div>


                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>App Status</label>
                        <div class="mb-3">
                          <select class="form-control" id= "app_status" name = "app_status">
                              <option value = ''>-----Select App Status-----</option>
                              @if($type == "DM")
                              <option value = '1'>App Installed</option>
                              @endif
                              <option value = '0'>App Not Installed</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                   <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                     <label>From Date & Time</label>
                       <div class="mb-3">
                    <input type="text" class="form-control datetimepicker" id="from_date_time" name="from_date_time" placeholder="Select Date & Time">
                   </div>
                   </div>
                </div>

                <div class="row">
                   <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                     <label>To Date & Time</label>
                       <div class="mb-3">
                    <input type="text" class="form-control datetimepicker" id="to_date_time" name="to_date_time" placeholder="Select Date & Time">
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
                  flatpickr("#from_date_time", {
                      enableTime: true,
                      dateFormat: "Y-m-d H:i:S",
                      time_24hr: true, 
                      altInput: true,
                      altFormat: "F j, Y - h:i K", // Example: January 22, 2025 - 10:30 AM
                      allowInput: true,
                      defaultDate: new Date().setHours(0, 0, 0, 0),
                      minuteIncrement: 1,
                      locale: {
                          firstDayOfWeek: 1 // Monday as first day
                      }
                  });
              });

        document.addEventListener("DOMContentLoaded", function() {
            flatpickr("#to_date_time", {
                enableTime: true,
                dateFormat: "Y-m-d H:i:S",
                time_24hr: true, 
                altInput: true,
                altFormat: "F j, Y - h:i K", // Example: January 22, 2025 - 10:30 AM
                allowInput: true,
                defaultDate: new Date(), // Sets the current date & time as default
                minuteIncrement: 1,
                locale: {
                    firstDayOfWeek: 1 // Monday as the first day
                }
            });
        });

</script>
@stop