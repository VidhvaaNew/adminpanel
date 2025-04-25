<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="google" content="notranslate">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/apple-icon.png')}}">
  <link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
  <link rel="stylesheet" href="{{asset('assets/css/whatsapp-ui.css')}}">
  <title>Vidhvaa-Whatsapp</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<div class="background-green"></div>

<div class="main-container">
  <div class="left-container">
      
    <!--header -->
    <div class="header">
      <div class="user-img">
        <img class="dp" src="{{asset('assets/img/logos/logo_mini.png')}}" alt="">
      </div>   
      <div class="nav-icons">
        <a href = "https://admin.vidhvaa.co.in/aspirant/dashboard" style = "text-decoration: none;" class="button-10">Back</a>
       
      </div>
    </div>
  
    <!--notification -->
    <div class="notif-box">
      <div class="notif-text">
           <p>Check Mobile Number</p>
           <input type="text" id = "ind_mobile" placeholder="Mobile No" class="form-control1">
      </div>
      <button id = "btn_check" class="button-42" style="margin-top:10px;">Check</button>
    </div>
      
    <!--search-container -->
    <div class="search-container">
      <div class="input"> <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text" placeholder="Search or start new chat   ">
      </div>
      <i class="fa-sharp fa-solid fa-bars-filter"></i>  
    </div>
      
      
    <!--chats -->      
    <div class="chat-list" id = "what_data">
    </div> 
    
  </div>
  
  <div class="right-container">
      <!--header -->
      <div class="header" id = "header_data">
        <div class="img-text">
          <div class="user-img">
          <div class='img-box'><p data-letters='MN'></p></div>
        </div>
          <h4>No User<br><span></span></h4>
        </div>
        <div class="nav-icons">
          <li><i class="fa-solid fa-magnifying-glass"></i></li>
          <li><i class="fa-solid fa-ellipsis-vertical"></i></li>
        </div>
      </div>
    
      <!--chat-container -->
      <div class="chat-container" id = "chat_data">
      </div>
      
      <!--input-bottom -->
      <div class="chatbox-input">
        <i class="fa-regular fa-face-grin"></i>
         <input type = 'hidden' id ='id_usr_mobile' value='' />
        <input type="text" placeholder="Type a message" id = "id_msg_send">
        <button id = "btn_send" class="button-10">Send</button>
      </div>
    </div>
    
  </div> 

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
 $(document).ready(function() 
 {

    if(detectMob()){
      window.open("https://admin.vidhvaa.co.in/aspirant/digital/whatsapp/view/mobile","_self")
    }

    loadWhatsappData();

    var intervalId = window.setInterval(function(){
      loadWhatsappData();
    }, 15000);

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
                let strTwo = data.from_user_name.substring(0,2);
                let spDate = data.created_at.split(" ");
                let urTime = convertTime(spDate[1]);
                let urDate = checkToday(spDate[0]) ? "" : spDate[0];

                str += "<div class='chat-box' id = 'msg_" + data.from_user_mobile + "_" + data.from_user_name +"'>";
                str += "<div class='img-box'><p data-letters='" + strTwo.toUpperCase() + "'></p></div>";
                str += "<div class='chat-details'><div class='text-head'><h4>" + data.from_user_name + "</h4><p class='time unread'>" +  urDate + " " + urTime + "</p></div>";
                str += "<div class='text-message'>";
                if(data.msg_type == 'text' || data.msg_type == 'reaction' || data.msg_type == 'REPLY'){
                  str += "<p >"+ data.msg_data +"</p>";
                }
                else if(data.msg_type == 'image'){
                  str += '<button class="btn btn-sm btn-info" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Image</button>';
                }
                else if(data.msg_type == 'video'){
                  str += '<button class="btn btn-sm btn-danger" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Video</button>';
                }
                else if(data.msg_type == 'audio'){
                  str += '<button class="btn btn-sm btn-warning" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Audio</button>';
                }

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

    $(document).on('click', '.chat-box', function(event){ 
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
      let strTwo = uName.substring(0,2);
      var hrData = "<div class='img-text'><div class='user-img'><p data-letters='" + strTwo.toUpperCase() + "'></p></div>";
      hrData    += "<h4>" + uName + "<br><span>" + uMobile +" </h4></div>";
      
      //alert(uMobile);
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
             hrData += "<div class='nav-icons' style ='font-size:0.8em; color:#555'>" + response.urName+ "</div>";
             $('#header_data').html(hrData);
             
            var result = response.Data;
            rightSideView(result, uMobile);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });

    }

    function rightSideView(result, uMobile)
    {
      var str = "<div id = 'msg_ind_id_" + uMobile + "'>";
      result.forEach(data => 
      {
        let spDate = data.created_at.split(" ");
        let urTime = convertTime(spDate[1]);
        let urDate = checkToday(spDate[0]) ? "" : spDate[0];
        var i = 0;
        
        if(data.from_user_mobile == uMobile)
        {
          
            //Incoming
            str += "<div class ='message-box friend-message'>";
            if(data.msg_type == 'text' || data.msg_type == 'reaction' || data.msg_type == 'REPLY'){
              str += "<p>"+ data.msg_data +" <br><span>" +  urDate + " " + urTime + "</span></p>";
            }
            else if(data.msg_type == 'image'){
              str += '<p><button class="btn btn-sm btn-info what-btn" id="view_'+ data.msg_img_id +'" >Image</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'video'){
              str += '<p><button class="btn btn-sm btn-danger what-btn" id="view_'+ data.msg_img_id +'" >Video</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'audio'){
              str += '<p><button class="btn btn-sm btn-warning what-btn" id="view_'+ data.msg_img_id +'" >Audio</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'TEMPLATE'){
              str += "<p>"+ data.msg_img_id +"<span>" +  urDate + " " + urTime + "</span><p>";
            }
            str += "</div>";
        }
        else if(data.to_user_mobile == uMobile)
        {
            //OutGoing
            str += "<div class ='message-box my-message'>";
            if(data.msg_type == 'text' || data.msg_type == 'reaction' || data.msg_type == 'REPLY'){
              str += "<p>"+ data.msg_data +"<br><span>" +  urDate + " " + urTime + "</span></p>";
            }
            else if(data.msg_type == 'image'){
              str += '<p><button class="btn btn-sm btn-info what-btn" id="view_'+ data.msg_img_id +'" >Image</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'video'){
              str += '<p><button class="btn btn-sm btn-danger what-btn" id="view_'+ data.msg_img_id +'" >Video</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'audio'){
              str += '<p><button class="btn btn-sm btn-warning what-btn" id="view_'+ data.msg_img_id +'" >Audio</button><span>' +  urDate + " " + urTime + '</span></p>';
            }
            else if(data.msg_type == 'TEMPLATE'){
              str += "<p>"+ data.msg_img_id +"<span>" +  urDate + " " + urTime + "</span></p>";
            }
            str += "</div>";
            
        }

        i++;
      });
      
      $('#chat_data').html(str);
    }

    $("#btn_check").click(function(event){
        event.stopPropagation();
        event.stopImmediatePropagation();
        event.preventDefault();
        var urMobile = $('#ind_mobile').val();

        //alert(urMobile);
        if(urMobile == ""){
          iziToast.error({title: 'Error', position: 'center', message: "User Mobile is required." });
          return false;
        }

        $('#id_usr_mobile').val(urMobile);

        jQuery.ajax({
            url:'get-ind-detail',
            type: 'GET',
            data:{mobile :urMobile},
            dataType: "json",
            success: function( response ){
                if(!response.Status) {
                  console.log("sorry");
                  return false;
                }

                let strTwo = response.userName.substring(0,2);
                var hrData = "<div class='img-text'><div class='user-img'><p data-letters='" + strTwo.toUpperCase() + "'></p></div>";
                hrData    += "<h4>" + response.userName + "<br><span>" + urMobile +" </h4></div>";
                hrData += "<div class='nav-icons' style ='font-size:0.8em; color:#555'>" + response.paidStatus+ "</div>";
                $('#header_data').html(hrData);
               
                var result = response.Data;
                rightSideView(result, urMobile);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });

    })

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

    function detectMob() {
      const toMatch = [
          /Android/i,
          /webOS/i,
          /iPhone/i,
          /iPad/i,
          /iPod/i,
          /BlackBerry/i,
          /Windows Phone/i
      ];
      
      return toMatch.some((toMatchItem) => {
          return navigator.userAgent.match(toMatchItem);
      });
    }


     


});
</script>
</body>
</html>