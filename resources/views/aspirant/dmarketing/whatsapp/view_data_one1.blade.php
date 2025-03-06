@extends('layouts.aspirant_without_nav')
@section('styles')  
     <style type="text/css">
       .what-btn{margin-bottom:4px !important;padding:4px 8px !important}
       .box3 {
          width: auto;
          margin: 15px 15px;
          border-radius: 15px;
          background: #fdfdfd;
          color: #8e44ad;
          padding: 20px;
          font-weight: 900;
          font-family: poppins;
          font-size:25px;
          position: relative;
          -webkit-box-shadow: 10px 7px 22px 1px rgba(227,224,227,1);
-moz-box-shadow: 10px 7px 22px 1px rgba(227,224,227,1);
box-shadow: 10px 7px 22px 1px rgba(227,224,227,1);
        }


        /* speech bubble 13 */

        .sb13:before {
          content: "";
          width: 0px;
          height: 0px;
          position: absolute;
          border-left: 15px solid #fdfdfd;
          border-right: 15px solid transparent;
          border-top: 15px solid #fdfdfd;
          border-bottom: 15px solid transparent;
          right: -16px;
          top: 0px;
        }


        /* speech bubble 14 */

        .sb14:before {
          content: "";
          width: 0px;
          height: 0px;
          position: absolute;
          border-left: 15px solid transparent;
          border-right: 15px solid #fdfdfd;
          border-top: 15px solid #fdfdfd;
          border-bottom: 15px solid transparent;
          left: -16px;
          top: 0px;
        }

        /* horizontal scrolling */
        h2 {
           color: blue;
        }
        .scrolling-wrapper {
           overflow-x: scroll;
           overflow-y: hidden;
           white-space: nowrap;
        }
         .scrolling-wrapper .card {
           display: inline-block;
        }
         .scrolling-wrapper-flexbox {
           display: flex;
           flex-wrap: nowrap;
           overflow-x: auto;
        }
         .scrolling-wrapper-flexbox .card {
           flex: 0 0 auto;
           margin-right: 3px;
        }
         .card {
           border: 2px solid red;
           width: 150px;
           height: 75px;
           background: black;
        }
         .scrolling-wrapper, .scrolling-wrapper-flexbox {
           height: 80px;
           margin-bottom: 20px;
           width: 100%;
           -webkit-overflow-scrolling: touch;
        }
         .scrolling-wrapper::-webkit-scrollbar, .scrolling-wrapper-flexbox::-webkit-scrollbar {
           display: none;
        }
 


       
     </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Whatsapp View</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-1">
@if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "SUPPORT" || $role->role == "TELECALLING")
<div class="row">
  <div class="col-6 d-flex align-items-center"> <h6 class="mb-0">Whatsapp View - Facebook Enquiry</h6> </div>
  <div class="col-6 text-end">
    <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/dashboard')}}">Back</a>
  </div>
</div>
<br>
<div class="row">
    <!-- first column -->
    <div class="col-lg-12 mb-md-0 mb-4">
      

      <div class="scrolling-wrapper">
        <div id = "what_data">
        </div>
      </div>
    </div>
</div>
<div class="row">
    <!-- second column -->
    <div class="col-lg-12 mb-md-0 mb-4">

      <div id = "ind_data" style="background:transparent;max-height: 63vh;overflow: auto;overflow-y:scroll; padding-right: 10px;border:1px solid #bb8fce; border-radius: 10px;margin-bottom: 5px;">
      </div>
      <div class="row">
        <div class="col-lg-3 mb-md-0 mb-4" style="margin-left:10px">
            <h6 id ="fr_mobile"></h6>
            <h6 id ="fr_name"></h6>
            <h6 id ="to_mobile"></h6>
        </div>
        <div class="col-lg-7 mb-md-0 mb-4">
            <textarea rows = "5" id="id_msg_send" class="form-control"></textarea>
        </div>
        <div class="col-lg-1 mb-md-0 mb-4">
            <input type = 'hidden' id ='id_usr_mobile' value='' />
            <button id = "btn_send" class="btn btn-primary">Send</button>
            <button id = "btn_clear" class="btn btn-primary">Clear</button>
        </div>
      </div>



    
    </div>
</div>
@endif
</div>
    
      
      
   
   
@stop
@section('scripts')
<script>
 $(document).ready(function() 
 {
    loadWhatsappData();

    var intervalId = window.setInterval(function(){
      loadWhatsappData();
    }, 5000);

    function loadWhatsappData()
    {
        $.ajaxSetup({
            headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
        });
        jQuery.ajax({
            url:'get-last-whatsapp',
            type: 'GET',
            dataType: "json",
            success: function( response ){
               if(!response.Status) {
                 return false;
               }

              var result = response.Data;
              var str = "";
              var i =0;

              result.forEach(data => 
              {
                str += "<div class='card' id = 'msg_" + data.from_user_mobile + "_" + data.from_user_name +"'><div class='card-body p-1'><div class='d-flex bd-highlight' >";
                str += "<div class='p-2 flex-shrink-1 bd-highlight'><i class='ni ni-chat-round text-success text-gradient'></i></div>";
                if(data.msg_type == 'text' || data.msg_type == 'reaction' ){
                  str += "<div class='p-2 w-100 bd-highlight'><h6>"+ data.msg_data +"</h6>";
                }
                else if(data.msg_type == 'image'){
                  str += '<div class="p-2 w-100 bd-highlight"><button class="btn btn-sm btn-info" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Image</button>';
                }
                else if(data.msg_type == 'video'){
                  str += '<div class="p-2 w-100 bd-highlight"><button class="btn btn-sm btn-danger" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Video</button>';
                }
                else if(data.msg_type == 'audio'){
                  str += '<div class="p-2 w-100 bd-highlight"><button class="btn btn-sm btn-warning" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Audio</button>';
                }
                str +=  data.from_user_name + '&nbsp;&nbsp;&nbsp;&nbsp;' + data.from_user_mobile + '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;' + data.created_at + "</div>";
                str += "</div></div></div>";
                
                i++;
              });
              $('#what_data').html(str);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
    }

    $(document).on('click', '.card-frame', function(event){ 
      event.stopPropagation();
      event.stopImmediatePropagation();
      var gid=this.id;
      var nid=gid.split("_");
      var uMobile = nid[1];
      callUserView(uMobile, nid[2]);
    });

    $(document).on('click', '.btn-info', function(event){ 
      event.stopPropagation();
      event.stopImmediatePropagation();
      var gid=this.id;
      var nid=gid.split("view_");
      var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/image?id=" + nid[1];
      var strWindowFeatures = "location=yes,height=600,width=600,scrollbars=yes,status=yes";
      window.open(url, 'Whatsapp Images', strWindowFeatures);
    });

    function callUserView(uMobile, uName)
    {
        $('#fr_mobile').html("Mobile No : " + uMobile);
        $('#fr_name').html("Name : " + uName);
        $('#to_mobile').html("Admin  No : 9384093936");
        $('#id_usr_mobile').val(uMobile);
        jQuery.ajax({
            url:'get-ind-whatsapp',
            type: 'GET',
            data:{mobile :uMobile},
            dataType: "json",
            success: function( response ){
               if(!response.Status) {
                 return false;
               }

              var result = response.Data;
              var str = "<div class='card card-frame' style='margin:12px 4px !important;background:#fef9e7;' id = 'msg_ind_id_" + uMobile + "'><div class='card-body p-1'>";
              var i =0;

              result.forEach(data => 
              {
                str += "<div class='row'>";
                if(data.from_user_mobile == uMobile)
                {
                    //Incoming
                    str += "<div class ='col-lg-7 mb-md-0 mb-1 text-left'><div class='box3 sb14'>";
                    if(data.msg_type == 'text' || data.msg_type == 'reaction' || data.msg_type == 'REPLY'){
                      str += "<p style='color:#8e44ad;font-size:18px'>"+ data.msg_data +"</p>";
                    }
                    else if(data.msg_type == 'image'){
                      str += '<button class="btn btn-sm btn-info what-btn" id="view_'+ data.msg_img_id +'" >Image</button>';
                    }
                    else if(data.msg_type == 'video'){
                      str += '<button class="btn btn-sm btn-danger what-btn" id="view_'+ data.msg_img_id +'" >Video</button>';
                    }
                    else if(data.msg_type == 'audio'){
                      str += '<button class="btn btn-sm btn-warning what-btn" id="view_'+ data.msg_img_id +'" >Audio</button>';
                    }
                    else if(data.msg_type == 'TEMPLATE'){
                      str += "<h6>"+ data.msg_img_id +"</h6>";
                    }
                    str +=  "<p style ='text-align:right;color:#000000;margin-top:5px;margin-bottom:5px;font-size:15px;'>" + data.created_at +" </p>";
                    str += "</div><div class ='col-lg-5 mb-md-0 mb-1 text-left'></div>";
                }
                else if(data.to_user_mobile == uMobile)
                {
                    //OutGoing
                    str += "<div class ='col-lg-5 mb-md-0 mb-0 text-left'></div>";
                    str += "<div class ='col-lg-7 mb-md-0 mb-1 text-end'><div class='box3 sb13'>";
                    if(data.msg_type == 'text' || data.msg_type == 'reaction' || data.msg_type == 'REPLY'){
                      str += "<p style='color:#8e44ad;font-size:18px'>"+ data.msg_data +"</p>";
                    }
                    else if(data.msg_type == 'image'){
                      str += '<button class="btn btn-sm btn-info what-btn" id="view_'+ data.msg_img_id +'" >Image</button>';
                    }
                    else if(data.msg_type == 'video'){
                      str += '<button class="btn btn-sm btn-danger what-btn" id="view_'+ data.msg_img_id +'" >Video</button>';
                    }
                    else if(data.msg_type == 'audio'){
                      str += '<button class="btn btn-sm btn-warning what-btn" id="view_'+ data.msg_img_id +'" >Audio</button>';
                    }
                    else if(data.msg_type == 'TEMPLATE'){
                      str += "<h6 style='color:#8e44ad;'>"+ data.msg_img_id +"</h6>";
                    }
                    str +=  "<p style ='text-align:left;color:#000000;margin-top:5px;margin-bottom:5px;font-size:15px;'>" + data.created_at +" </p>";
                    str += "</div>";
                    
                }
                str += "</div></div>";
                
                
                i++;
              });
              str += "</div></div>";
              $('#ind_data').html(str);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });

    

    }

    $("#btn_send").click(function(event){
        event.stopPropagation();
        event.stopImmediatePropagation();
        var urMobile = $('#id_usr_mobile').val();
        var sendMsg  = $('#id_msg_send').val();

        if(urMobile == ""){
          iziToast.error({title: 'Error', position: 'center', message: "User Mobile is required." });
          return false;
        }

        if(sendMsg == ""){
          iziToast.error({title: 'Error', position: 'center', message: "Message Field is required." });
          return false;
        }

        iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'Whatsapp', zindex: 999, title: 'Send Message',
            message: 'Are you sure?' + '\n Mobile :' + urMobile + '\n Message :' + sendMsg,
            position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) { 
                  instance.hide({ transitionOut: 'fadeOut' }, toast, 'button'); 
                  sendWhatMessage(urMobile, sendMsg);
                }, true],
                ['<button>NO</button>', function (instance, toast) { instance.hide({ transitionOut: 'fadeOut' }, toast, 'button'); }],
            ],
            onClosing: function(instance, toast, closedBy){
                console.info('Closing | closedBy: ' + closedBy);
            },
            onClosed: function(instance, toast, closedBy){
                console.info('Closed | closedBy: ' + closedBy);
            }
        });

    })

    function sendWhatMessage(urMobile, msgData)
    {
        $.ajaxSetup({
            headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
        });
        jQuery.ajax({
            url:'send-reply',
            type: 'POST',
            data: {id:urMobile, replyMsg:msgData},
            dataType: "json",
            success: function( response ){
               if(response.Status) {
                 iziToast.success({ title: 'OK', message: 'Successfully sent Message!' });
               }
               else {
                iziToast.error({title: 'Error', position: 'center', message: "Sorry!." });
               }
               clearData();
               
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
    }


     $("#btn_clear").click(function(event){
        event.stopPropagation();
        event.stopImmediatePropagation();
        clearData();
      });

     function clearData()
     {
        $('#id_usr_mobile').val("");
        $('#id_msg_send').val("");
        $('#fr_mobile').html("" );
        $('#to_mobile').html("");
        $('#ind_data').html("");
        $('#fr_name').html("");
     }

      $(document).on('click', '.btn-warning', function(event){ 
        event.stopPropagation();
        event.stopImmediatePropagation();
        var gid=this.id;
        var nid=gid.split("view_");
        var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/audio?id=" + nid[1];
        var strWindowFeatures = "location=yes,height=600,width=600,scrollbars=yes,status=yes";
        window.open(url, 'Whatsapp Images', strWindowFeatures);
    });

      $(document).on('click', '.btn-danger', function(event){ 
        event.stopPropagation();
        event.stopImmediatePropagation();
        var gid=this.id;
        var nid=gid.split("view_");
        var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/video?id=" + nid[1];
        var strWindowFeatures = "location=yes,height=600,width=600,scrollbars=yes,status=yes";
        window.open(url, 'Whatsapp Images', strWindowFeatures);
    });


     


});
</script>
@stop