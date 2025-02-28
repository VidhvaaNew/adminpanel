@extends('layouts.aspirant')
@section('styles')  
    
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
            <h6 class="mb-0">Email Notification Send</h6>
          </div>
          <div class="col-6 text-end">
            <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/email/send/three')}}">Back</a>
          </div>
        </div>

        <br>

        <div class="row">
          <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
            <table class="table table-striped align-items-center mb-0">
              <tr><th>Mail Provider</th><td>{{$smtpServer}}</td></tr>
              <tr><th>Sender Name</th><td>{{$from_mail}}</td></tr>
              <tr><th>Mail Template</th><td>{{$templateName}}</td></tr>
              <tr><th>Mail Subject</th><td>{{$subject}}</td></tr>
            </table>
          </div>
          <div class="col-6 ">    

            <input type = "hidden" id = "_token"      name = "_token"      value="{{ csrf_token() }}" />
            <input type = "hidden" id = "smtpServer"  name = "smtpServer"  value = "{{$smtpServer}}" />
            <input type = "hidden" id = "from_mail"   name = "from_mail"   value = "{{$from_mail}}" />
            <input type = "hidden" id = "templateName"name = "templateName"value = "{{$templateName}}" />
            <input type = "hidden" id = "subject"     name = "subject"     value = "{{$subject}}" />
          
          </div>
        </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
          <hr>
          <div class="row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                <label>Mail id's (separated By Comma)</label>
                <div class="mb-3">
                  <textarea class="form-control" id= "mail_ids" name = "mail_ids" rows="6"></textarea>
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
      
      var mail_ids  = $('#mail_ids').val();
      var keyValue = $('#key_value').val();

      if(mail_ids == "") {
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
        var smtpServer    = $('#smtpServer').val().trim();  // Encode to Base64
        var from_mail     = $('#from_mail').val().trim();
        var templateName  = $('#templateName').val().trim();
        var subject       = $('#subject').val().trim();
        var mail_ids      = $('#mail_ids').val().trim();  // List of emails (comma-separated)
        var keyValue      = $('#key_value').val().trim();
        var csrf          = $('#_token').val();

        if (!smtpServer || !from_mail || !templateName || !mail_ids || !keyValue) {
            iziToast.error({ title: 'Error', message: 'All fields are required!', position: 'center' });
            return;
        }


      $('#overlay').show();

      $.ajax({
        url:"{{ url('aspirant/digital/email/send/mail')}}",
          type: 'POST',
          data: {
                smtpServer  : smtpServer,
                from_mail   : from_mail,
                templateName: templateName,
                subject     : subject,
                mail_ids    : mail_ids,
                keyValue    : keyValue,
                _token      : csrf
            },
          dataType: "json",
          success: function (data) {
                $('#overlay').hide(); // Hide loading overlay
                
                if (data.Status) {
                    iziToast.success({ title: 'Success', message: data.Message, position: 'center' });
                } else {
                    iziToast.error({ title: 'Error', message: data.Message, position: 'center' });
                }

                $('#txt_reply').text(data.Message);
            },
            error: function (xhr, status, error) {
                console.error("Error:", xhr.responseText);
                $('#overlay').hide();
                iziToast.error({ title: 'Error', message: 'Something went wrong!', position: 'center' });
            }
      });

    
  }

}); 
</script>
@stop