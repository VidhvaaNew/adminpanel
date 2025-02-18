@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus:</a></li>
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
      <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Node Whatsapp Send</h6> </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/dashboard')}}">Back</a>
      </div>
    </div>
    @if(isset($Result))
    <div id="notification-message" class="alert {{ $Result['status'] ? 'alert-success' : 'alert-danger' }}">
        {{ $Result['status'] ? 'Success: ' . $Result['successMessage'] : 'Failure: ' . $Result['failureMessage'] }}
    </div>
    @endif
  </div>

  <div class="card-body px-4 pt-2 pb-2">
  <form role="form" id="paid_form" method = "POST" action = "{{url('bible/digital/node-whatsapp/send/two')}}">
   @csrf
   <input type="hidden" name="_token" value="{{ csrf_token() }}" />
   <div class="row">
      <div class="col-12 col-sm-12 col-md-4 col-lg-4">
          <label>Template Name </label>
          <div class="mb-3">
            <select class="form-control" id= "template_name" name = "template_name">
                <option value = ''>-----Select Template-----</option>
                @foreach($templateDetail as $cat)
                    @if($cat['template_name'] == "30_days_challenge")
                        <option value = "{{$cat['template_name']}}" selected>{{$cat['template_name']}}</option>
                    @else
                        <option value = "{{$cat['template_name']}}">{{$cat['template_name']}}</option>
                    @endif
                    
                @endforeach
            </select>
          </div>
      </div>
    </div>
    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Header Parameter</label>
            <div class="mb-3">
            <select class="form-control" id= "header_parameter" name = "header_parameter">
                <option value = 'YES'>YES</option>
                <option value = 'NO'>NO</option>
            </select>
          </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Header Parameter Type</label>
            <div class="mb-3">
            <select class="form-control" id= "header_parameter_type" name = "header_parameter_type">
                <option value = 'image'>IMAGE</option>
                <option value = 'video' selected>VIDEO</option>
                <option value = 'text'>TEXT</option>
            </select>
          </div>
        </div>
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <label>Header Parameter Value</label>
            <div class="mb-3">
              <input type = "text" class="form-control" id= "header_parameter_value" name = "header_parameter_value"  value = 'https://d3t1ql1vwawnhc.cloudfront.net/videos/vidhvaa/prayer_2.mp4'/>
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
<script>
$(document).ready(function() 
{
 
  $("#paid_form").validate({
    rules: {         
        ny_title   : "required",             
        ny_type    : "required",                  
        ex_type    : "required",             
    },                    
    messages: {
        ny_title    : "Title is Empty",    
        ny_type     : "Type is Empty",    
        ex_type     : "Exam Type is Empty",    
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
@stop