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
<div id="overlay">
  <div class="spinner">
    <!--<img src="{{asset('assets/img/logos/logo_mini.png')}}" style = "height:60px;width: 60px;" alt = "logo" />-->
  </div>
</div>
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="row">
          <div class="col-6 d-flex align-items-center">
            <h6 class="mb-0">Node Whatsapp Send</h6>
          </div>
          <div class="col-6 text-end">
            <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/node-notification/send/one')}}">Back</a>
          </div>
        </div>

        <br>

        <div class="row">
          <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
            <table class="table table-striped align-items-center mb-0">
              <tr><th>Header Parameter</th><td>{{$headerParameter}}</td></tr>
              <tr><th>Header Parameter Type</th><td>{{$headerType}}</td></tr>
              <tr><th>Header Uri</th><td>{{$headerUri}}</td></tr>
            </table>
          </div>
          <div class="col-6 ">
            <table class="table table-striped align-items-center mb-0">
              <tr><th>Title</th><td>{{$tempName}}</td></tr>
            </table>
            
            <input type = "hidden" id = "_token"            name = "_token"            value="{{ csrf_token() }}" />
            <input type = "hidden" id = "tempName"          name = "tempName"          value = "{{base64_encode($tempName)}}" />
            <input type = "hidden" id = "headerParameter"   name = "headerParameter"         value = "{{base64_encode($headerParameter)}}" />
            <input type = "hidden" id = "headerType"         name = "headerType"         value = "{{base64_encode($headerType)}}" />
            <input type = "hidden" id = "headerUri"        name = "headerUri"        value = "{{base64_encode($headerUri)}}" />
          </div>
        </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
          <hr>
          <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label>Mobile Numbers (separated By Comma)</label>
                <div class="mb-3">
                  <textarea class="form-control" id= "mobile_nos" name = "mobile_nos" rows="6"></textarea>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-3 col-lg-3 ">
                <label>Password</label>
                <div class="mb-3">
                  <input type="password" class="form-control" id= "key_value" name = "key_value" value = "">
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-3 col-lg-3 ">
                <label></label>
                <div class="mb-3">
                  <button id="btn_send" class="btn btn-outline-info text-info text-gradient font-weight-bold">Send</button>
                </div>
            </div>
          </div>
          <hr>
          <div class="row">
            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                <p id = "txt_reply">No Reply</p>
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
  var count = 0;
  $('#overlay').hide();
  

  $('#btn_send').on('click',function(e)
  {
      e.preventDefault();
      
      var mobileNos  = $('#mobile_nos').val();
      var keyValue = $('#key_value').val();

      if(mobileNos == "") {
          iziToast.error({ title: 'Error', balloon:true, position: 'center', message: "start Id is Empty"});
          return false;
      }
      if(keyValue == "") {
          iziToast.error({ title: 'Error', balloon:true, position: 'center', message: "key is Empty"});
          return false;
      }
      
      iziToast.question({
        timeout: 20000,
        close: false,
        overlay: true,
        displayMode: 'once',
        id: 'question',
        zindex: 999,
        title: 'Push Notification ',
        message: 'Send Node Notification',
        position: 'center',
        buttons: [
            ['<button><b>YES</b></button>', function (instance, toast) {
                instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                callAjax();

     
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
  });

  function callAjax()
  {
      var tempName          = $('#tempName').val();
      var headerParameter   = $('#headerParameter').val();
      var headerType        = $('#headerType').val();
      var headerUri         = $('#headerUri').val();
      var mobileNos         = $('#mobile_nos').val();
      var keyValue          = $('#key_value').val();
      var csrf              = $('#_token').val();

      $('#overlay').show();

      $.ajax({
        url:"{{ url('bible/digital/node-whatsapp/send/three')}}",
          type: 'POST',
          data:{'templateName':tempName, 'url':headerUri,  'type':headerType, 'mobileNo':mobileNos, 'keyValue':keyValue, "_token": csrf },
          success: function( data ){
            $('#overlay').hide();
            console.log(data);
            
                iziToast.success({title: 'Vidhvaa Notification', balloon:true, position: 'center', message: data['Message'] });
             

             $('#txt_reply').text(data['Message']);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              $('#overlay').hide();
          }
      });

    
  }

}); 
</script>
@stop