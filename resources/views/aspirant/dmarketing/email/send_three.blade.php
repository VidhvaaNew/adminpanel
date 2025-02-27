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
      <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Email Send</h6> </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
      </div>
    </div>
    @if(session('message'))
    <div style="width: 33%;" class="alert alert-success alert-dismissible fade show" role="alert" id="success-message">
        {{ session('message') }}
    </div>
  @endif
  </div>

  <div class="card-body px-4 pt-2 pb-2">
  <form role="form" id="paid_form" method = "POST" action = "{{url('aspirant/digital/email/send/three/mail')}}">
    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
    <!-- <div class="row">
      <div class="col-12 col-sm-12 col-md-4 col-lg-4">
          <label>Template Name </label>
          <div class="mb-3">
            <select class="form-control" id= "template_name" name = "template_name">
                <option value = ''>-----Select Template-----</option>
                <option value = "6">78-Independence-Day-Promotion</option>
                <option value = "7">78-Independence-Winners-Alert</option>
            </select>
          </div>
      </div>
    </div> -->
    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>TO Mail</label>
            <div class="mb-3">
              <input type = "text" class="form-control" id= "to_mail" name = "to_mail" title="Enter sender mail address" />
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Sender name</label>
            <div class="mb-3">
              <input type = "text" class="form-control" id= "senders_name" name = "senders_name"/>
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
        to_mail  : "required",             
        senders_name  : "required",
        pass_word  : "required"
    },                    
    messages: {
        to_mail  : "Mail is Empty",    
        senders_name  : "Sender name is Empty",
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
          onClosing: function(instance, toast, closedBy){ console.info('Closing | closedBy: ' + closedBy); },
          onClosed: function(instance, toast, closedBy){ console.info('Closed | closedBy: ' + closedBy); },
          iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
        });
      }
  });

setTimeout(function() {
            $("#success-message").fadeOut(1000);
        }, 3000); // 3 seconds
  
}); 

</script>
@stop