@extends('layouts.school_new')
@section('styles')  
    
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
                  <h6 class="mb-0">Send Notification</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/notification/send/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <table class="table table-striped align-items-center mb-0">
                    <tr><th>User Category</th><td>{{$noteCate}}</td></tr>
                    <tr><th>Notfication Type</th><td>{{$noteType}}</td></tr>
                    <tr><th>Notfication Id</th><td>{{$noteKey}}</td></tr>
                    <tr><th>Background Color</th><td>{{$backColor}}</td></tr>
                    <tr><th>Text Color</th><td>{{$textColor}}</td></tr>
                    <tr><th>Exam Type</th><td>{{$examType}}</td></tr>
                    <tr><th>Plan Code</th><td>{{$planCode}}</td></tr>
                    <tr><th>Web Url</th><td>{{$webUrl}}</td></tr>
                  </table>
                </div>
                <div class="col-6 ">
                  <table class="table table-striped align-items-center mb-0">
                    <tr><th>Title</th><td>{{$noteTitle}}</td></tr>
                    <tr><th>Content</th><td> <div class="text-wrap"style="width:320px;">{{$noteContent}}</div></td></tr>
                    <tr><th>HTML Content</th><td>{!!$noteHtmlContent !!}</td></tr>
                  </table>
                  
                  <input type = "hidden" id = "_token"            name = "_token"            value="{{ csrf_token() }}" />
                  <input type = "hidden" id = "note_key"          name = "note_key"          value = "{{base64_encode($noteKey)}}" />
                  <input type = "hidden" id = "note_type"         name = "note_type"         value = "{{base64_encode($noteType)}}" />
                  <input type = "hidden" id = "exam_type"         name = "exam_type"         value = "{{base64_encode($examType)}}" />
                  <input type = "hidden" id = "back_color"        name = "back_color"        value = "{{base64_encode($backColor)}}" />
                  <input type = "hidden" id = "text_color"        name = "text_color"        value = "{{base64_encode($textColor)}}" />
                  <input type = "hidden" id = "open_direct"       name = "open_direct"       value = "{{base64_encode($openDirect)}}" />
                  <input type = "hidden" id = "note_cate"         name = "note_cate"         value = "{{base64_encode($noteCate)}}" />
                  <input type = "hidden" id = "note_title"        name = "note_title"        value = "{{base64_encode($noteTitle)}}" />
                  <input type = "hidden" id = "note_content"      name = "note_content"      value = "{{base64_encode($noteContent)}}" />
                  <input type = "hidden" id = "note_content_html" name = "note_content_html" value = "{{base64_encode($noteHtmlContent)}}" />
                  <input type = "hidden" id = "web_url"           name = "web_url"           value = "{{base64_encode($webUrl)}}" />

                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <hr>
                <div class="row">
                  <div class="col-3 ">
                      <label>Starting Id</label>
                      <div class="mb-3">
                        <input type="number" class="form-control" id= "start_id" name = "start_id" value = "{{$userId}}">
                      </div>
                  </div>
                  <div class="col-3 ">
                      <label>User's Count</label>
                      <div class="mb-3">
                        <input type="number" class="form-control" id= "user_count" name = "user_count" value = "{{$userCount}}">
                      </div>
                  </div>
                  <div class="col-3 ">
                      <label>Key</label>
                      <div class="mb-3">
                        <input type="password" class="form-control" id= "key_value" name = "key_value" value = "">
                      </div>
                  </div>
                   <div class="col-2 ">
                      <label></label>
                      <div class="mb-3">
                        <button id="btn_send" class="btn btn-outline-info text-info text-gradient font-weight-bold">Send</button>
                      </div>
                  </div>
                  <div class="col-1 ">
                      <label style="font-size:60px;" id="idTot"></label>
                      
                  </div>
                </div>
                <hr>
                 <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Reply</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                  </tbody>
                </table>
              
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
  $(document).on('change', '#ex_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#cat_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
            url:"{{ url('school-v2/schedule/result/getPlan')}}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode},
             
              success: function( data ){
                 $('#plan_code').empty();
                 $('#plan_code').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
      }
  });

  $('#btn_send').on('click',function(e)
  {
      e.preventDefault();
      
      var startId  = $('#start_id').val();
      var userCnt  = $('#user_count').val();
      var keyValue = $('#key_value').val();

      if(startId == "") {
          iziToast.error({ title: 'Error', balloon:true, position: 'center', message: "start Id is Empty"});
          return false;
      }

      if(userCnt == "") {
          iziToast.error({ title: 'Error', balloon:true, position: 'center', message: "User Count is Empty"});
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
        message: 'Start Id-->' + startId + '  Count--->' + userCnt,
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
      var ntKey         = $('#note_key').val();
      var ntCate        = $('#note_cate').val();
      var ntType        = $('#note_type').val();
      var exType        = $('#exam_type').val();
      var bkColor       = $('#back_color').val();
      var txColor       = $('#text_color').val();
      var opDirect      = $('#open_direct').val();
      var ntTitle       = $('#note_title').val();
      var ntContent     = $('#note_content').val();
      var ntContentHtml = $('#note_content_html').val();
      var startId       = $('#start_id').val();
      var userCnt       = $('#user_count').val();
      var keyValue      = $('#key_value').val();
      var pCode         = $('#plan_code').val();
      var csrf          = $('#_token').val();

      /*if(parseInt(userCnt) > 100){
        iziToast.error({ title: 'Error', balloon:true, position: 'center', message: "Count is Greater Than 100"});
        return false;
      }*/

      $('#overlay').show();


      $.ajax({
        url:"{{ url('school-v2/notification/send/three')}}",
          type: 'POST',
          data:{'key':ntKey, 'type':ntType, 'cat':ntCate, 'title':ntTitle, 'content':ntContent, 'exType':exType, 'bkColor':bkColor, 'txColor':txColor,
                          'cHtml':ntContentHtml, 'start':startId, 'count':userCnt, 'opDirect':opDirect, 'keyValue':keyValue, 'planCode':pCode, "_token": csrf },
          dataType: "json",
          success: function( data ){
            $('#overlay').hide();
            
             //console.log(data['state']);
            
             if(data['Status'])
             {
                iziToast.success({title: 'Vidhvaa Notification', balloon:true, position: 'center', message: 'Process Completed!' });
                //Success
                var str = "";
                var cnt = 0;
                var j   = 1;
                for(var i = 0; i < data['Data'].length; i++)
                {
                    var row = data['Data'][i];

                    str += "<tr><td>" + j + "<td>";
                    str += "<td>" + row['id'] + "<td>";
                    str += "<td>" + row['code'] + "<br>" + row['name'] + "<td>";
                    str += "<td>" + row['mobile'] + "<br>" + row['email'] + "<td>";
                    str += "<td>" + row['dist'] + "<br>" + row['state'] + "<td>";
                    str += "<td>" + row['status'] + "<td>";
                    str += "<td><div class ='text-wrap' style='width:300px'>" + row['reply'] + "</div><td>";
                    str += "</tr>";

                    if(row['status'] == "SUCCESS"){
                      cnt++;
                    }

                    j++;
                }

                str += "<tr><td><td><td><td><td><td><td><td><td>Total SUCCESS<td><td>" + cnt + "<td><td><td></tr>";
              
                count = parseFloat(count) + parseFloat(data['totalSucces']);
                $('#tbl_body').html(str);
                $('#start_id').val(data['nextId']);
                $('#idTot').text(data['totalSucces'] + "-" +count);
             }
             else
             {
                iziToast.error({ title: 'Error', balloon:true, position: 'center', message: data['Message']});
             }
           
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