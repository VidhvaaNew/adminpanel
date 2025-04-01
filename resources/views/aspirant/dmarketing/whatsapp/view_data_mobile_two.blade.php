<!DOCTYPE html>
<html lang="en" translate="no">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="theme-color" content="#165e54" />
	<meta name="google" content="notranslate">
	<link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/apple-icon.png')}}">
	<link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
	<title>Vidhvaa-Whatsapp</title>
	<!-- StyleSheet -->
	<link href="https://fonts.googleapis.com/css?family=Roboto:400,700,300"  rel="stylesheet" />
	<link rel="stylesheet" href="{{asset('assets/css/whatsapp_devices.min.css')}}">
	<link rel="stylesheet" href="{{asset('assets/css/whatsapp-mobile-ui-two.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/material-design-iconic-font/2.1.2/css/material-design-iconic-font.min.css"  />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

<div class="page">
<div class="marvel-device nexus5">
<div class="screen">

<div class="screen-container">
   
    <div class="chat">
      <div class="chat-container">
        <div class="conversation">
        	 	
          <div class="conversation-container">
          	<div class="user-bar">
	          <div class="back" id = "btn_back">
	            <i class="zmdi zmdi-arrow-left zmdi-hc-2x" ></i>
	          </div>
	          <div class="avatar">
	            <p data-letters='VD' style="margin-top: 3px !important;"></p>
	          </div>
	          <div class="name">
	            <span>{{$userName}}</span>
	            <span class="status">{{$userMobile}}</span>
	          </div>
	          <div class="actions more">
	            <div class="status">{{$paidStatus}}</div>
	          </div>
	        </div>	
	        <br>
          	<?php
          		$str = "";
          		foreach($Data as $d)
          		{
          			$dateTime = explode(" ", $d->created_at);
          			$urDate   = ($dateTime[0] == date('Y-m-d')) ? "" : $dateTime[0]; 
          			$urTime   = date('h:i A', strtotime($d->created_at)); 
          			$msgType  = $d->msg_type;
          			if($d->from_user_mobile == $userMobile) {

          				$str .= "<div class='message received'>";
          				if($msgType == 'text' || $msgType == 'reaction' || $msgType == 'REPLY'){
          					$str .= $d->msg_data;
	                    }
	                    else if($msgType == 'image'){
	                      	$str .= '<button class="btn btn-sm btn-info what-btn" id="view_' . $d->msg_img_id .'" >Image</button>';
	                    }
	                    else if($msgType == 'video'){
	                      	$str .= '<button class="btn btn-sm btn-danger what-btn" id="view_'. $d->msg_img_id .'" >Video</button>';
	                    }
	                    else if($msgType == 'audio'){
	                      	$str .=  '<button class="btn btn-sm btn-warning what-btn" id="view_'. $d->msg_img_id .'" >Audio</button>';
	                    }
	                    else if($msgType == 'TEMPLATE'){
	                    	$str .= $d->msg_img_id;
	                    }
          				$str .= "<span class='metadata'><span class='time'>" . $urDate ." ".$urTime. "</span></span></div>";
                	}
                	else if($d->to_user_mobile == $userMobile) {
                		$str .= "<div class='message sent'>";
          				if($msgType == 'text' || $msgType == 'reaction' || $msgType == 'REPLY'){
          					$str .= $d->msg_data;
	                    }
	                    else if($msgType == 'image'){
	                      	$str .= '<button class="btn btn-sm btn-info what-btn" id="view_' . $d->msg_img_id .'" >Image</button>';
	                    }
	                    else if($msgType == 'video'){
	                      	$str .= '<button class="btn btn-sm btn-danger what-btn" id="view_'. $d->msg_img_id .'" >Video</button>';
	                    }
	                    else if($msgType == 'audio'){
	                      	$str .=  '<button class="btn btn-sm btn-warning what-btn" id="view_'. $d->msg_img_id .'" >Audio</button>';
	                    }
	                    else if($msgType == 'TEMPLATE'){
	                    	$str .= $d->msg_img_id;
	                    }
          				$str .= "<span class='metadata'><span class='time'>" . $urDate ." ".$urTime. "</span></span></div>";
                	}
          		}

          		echo $str;
          	?>
          	<!--
            <div class="message sent">
              What happened last night swaibu?
              <span class="metadata">
                  <span class="time"></span><span class="tick"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" id="msg-dblcheck-ack" x="2063" y="2076"><path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.88a.32.32 0 0 1-.484.032l-.358-.325a.32.32 0 0 0-.484.032l-.378.48a.418.418 0 0 0 .036.54l1.32 1.267a.32.32 0 0 0 .484-.034l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.88a.32.32 0 0 1-.484.032L1.892 7.77a.366.366 0 0 0-.516.005l-.423.433a.364.364 0 0 0 .006.514l3.255 3.185a.32.32 0 0 0 .484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="#4fc3f7"/></svg></span>
              </span>
            </div>
            <div class="message received">
              You were drunk.
              <span class="metadata"><span class="time"></span></span>
            </div>
            <div class="message sent">
              No I wasn't.
              <span class="metadata">
                  <span class="time"></span><span class="tick"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="15" id="msg-dblcheck-ack" x="2063" y="2076"><path d="M15.01 3.316l-.478-.372a.365.365 0 0 0-.51.063L8.666 9.88a.32.32 0 0 1-.484.032l-.358-.325a.32.32 0 0 0-.484.032l-.378.48a.418.418 0 0 0 .036.54l1.32 1.267a.32.32 0 0 0 .484-.034l6.272-8.048a.366.366 0 0 0-.064-.512zm-4.1 0l-.478-.372a.365.365 0 0 0-.51.063L4.566 9.88a.32.32 0 0 1-.484.032L1.892 7.77a.366.366 0 0 0-.516.005l-.423.433a.364.364 0 0 0 .006.514l3.255 3.185a.32.32 0 0 0 .484-.033l6.272-8.048a.365.365 0 0 0-.063-.51z" fill="#4fc3f7"/></svg></span>
              </span>
            </div>
            <div class="message received">
              <span id="random">You were hugging an old man with a beard screaming "DUMBLEDORE YOU'RE ALIVE!"</span>
              <span class="metadata"><span class="time"></span></span>
            </div>
        -->
          </div>
          <form class="conversation-compose">
            <div class="emoji">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" id="smiley" x="3147" y="3209"><path fill-rule="evenodd" clip-rule="evenodd" d="M9.153 11.603c.795 0 1.44-.88 1.44-1.962s-.645-1.96-1.44-1.96c-.795 0-1.44.88-1.44 1.96s.645 1.965 1.44 1.965zM5.95 12.965c-.027-.307-.132 5.218 6.062 5.55 6.066-.25 6.066-5.55 6.066-5.55-6.078 1.416-12.13 0-12.13 0zm11.362 1.108s-.67 1.96-5.05 1.96c-3.506 0-5.39-1.165-5.608-1.96 0 0 5.912 1.055 10.658 0zM11.804 1.01C5.61 1.01.978 6.034.978 12.23s4.826 10.76 11.02 10.76S23.02 18.424 23.02 12.23c0-6.197-5.02-11.22-11.216-11.22zM12 21.355c-5.273 0-9.38-3.886-9.38-9.16 0-5.272 3.94-9.547 9.214-9.547a9.548 9.548 0 0 1 9.548 9.548c0 5.272-4.11 9.16-9.382 9.16zm3.108-9.75c.795 0 1.44-.88 1.44-1.963s-.645-1.96-1.44-1.96c-.795 0-1.44.878-1.44 1.96s.645 1.963 1.44 1.963z" fill="#7d8489"/></svg>
            </div>
            <input type = 'hidden' id ='id_usr_mobile' value='{{$userMobile}}' />
            <input class="input-msg" name="id_msg_send"  id = "id_msg_send" placeholder="Type a message..." autocomplete="off" autofocus>
            <div class="photo">
              <img src="https://i.ibb.co/zNL2yg0/ib-attach.png" alt="" width="25" height="25">
              <img src="https://i.ibb.co/vHXYtHF/ib-camera.png" alt="" width="25" height="25">
            </div>
            <button class="send" id = "btn_send">
                <div class="circle">
                  <i class="zmdi zmdi-mail-send"></i>
                </div>
              </button>
          </form>
        </div>
      </div>
    </div>


</div>
</div>
</div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$(document).ready(function() 
{

	

    function convertTime(timeString) {
        const [hourString, minute] = timeString.split(":");
        const hour = +hourString % 24;
        return (hour % 12 || 12) + ":" + minute + (hour < 12 ? "AM" : "PM");
    }

    function checkToday(todayDate) {
      let inputDate = new Date(todayDate);
      let todaysDate = new Date();
      if(inputDate.setHours(0,0,0,0) == todaysDate.setHours(0,0,0,0)) {
          return true;
      }
      return false;
    }

    $("#btn_send").click(function(event){
        event.stopPropagation();
        event.stopImmediatePropagation();
        event.preventDefault();
        var urMobile = $('#id_usr_mobile').val();
        var sendMsg  = $('#id_msg_send').val();

        //alert(urMobile);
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

    

	$("#btn_back").click(function(e){
		e.preventDefault();
        window.open("https://admin.vidhvaa.co.in/aspirant/digital/whatsapp/view/mobile","_self")
    }); 


   

	
});
</script>
</body>
</html>
