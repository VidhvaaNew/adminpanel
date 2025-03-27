<!doctype html>
<html lang="en">
<head>
<!-- Required meta tags -->
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<title>Vidhvaa</title>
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

    .container-fluid {
      padding: 30px;
      display: flex;
      flex-direction: column;
      height: calc(100vh - 16px);
    }

    header {
      background: #f2f4f4 ;
      flex-grow: 1;
      display: block
      padding:10px;
    }

    main {
      width:  100%;
      flex-grow: 5;
      display: block
      overflow-y:scroll;
    }

    footer {
      flex-grow: 1;
      display: block
    }

    #ind_data{
      background:transparent;max-height: 60vh;overflow: auto;overflow-y:scroll; padding-right: 10px;border:1px solid #bb8fce; border-radius: 10px;margin-bottom: 5px;
    }

    @media (max-width:801px)  { 
    /* tablet, landscape iPad, lo-res laptops ands desktops */ 
      #ind_data{
        background:transparent;max-height: 50vh;overflow: auto;overflow-y:scroll; padding-right: 10px;border:1px solid #bb8fce; border-radius: 10px;margin-bottom: 5px;
      }

      .box3 {
          width: auto;
          margin: 8px 8px;
          border-radius: 15px;
          background: #fdfdfd;
          color: #8e44ad;
          padding: 15px;
          font-weight: 900;
          font-family: poppins;
          font-size:19px;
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
    }

    .hori-scrolling-wrapper {
        width: 99%;
        overflow-x: auto;
        white-space: nowrap;
    }

    .floatLeft {
      width: 420px;
      background-image: linear-gradient(to left bottom, #f5e9fb, #efebfd, #eaedfc, #e7effb, #e6f0f8);
      border-left: 7px solid #f5b041;
      min-height: 130px;
      margin:10px 10px; 
      padding: 5px 5px;
      display: inline-block;
      box-shadow: 0 4px 10px rgba(0,0,0,.25);
      border-radius: 15px;
    }
   
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body style="background:#f2f4f4 ">
<div class="container-fluid">

<header>
  <div class="row">
    <div class="col-12 col-sm-12 col-xs-12 col-md-6 col-lg-6"> <h6 class="mb-0">Whatsapp : 9384093936 &nbsp; &nbsp; &nbsp; <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/dashboard')}}">Back</a></h6> </div>
  </div>

  <div class="row">
    <!-- First row -->
    <div class="col-12 col-sm-12 col-xs-12 col-md-12 col-lg-12">
        <div class="hori-scrolling-wrapper">
            <div id = "what_data" style="padding-right: 10px;">
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-12 col-xs-12 col-md-6 col-lg-6">
        <h6 id ="fr_mobile"></h6>
        <h6 id ="fr_name"></h6>
    </div>
  </div>
</header>

<main>
  <div class="row">
    <!-- second row -->
    <div class="col-lg-12 mb-md-0 mb-4 text-left">
      <div id = "ind_data" >
      </div>
    </div>
  </div>
</main>

<footer>
  <div class="row">
      <div class="col-lg-7 mb-md-0 mb-4">
          <textarea rows = "5" id="id_msg_send" class="form-control"></textarea>
      </div>
      <div class="col-lg-1 mb-md-0 mb-4">
          <input type = 'hidden' id ='id_usr_mobile' value='' />
          <button id = "btn_send" class="btn btn-primary">Send</button>
          <button id = "btn_clear" class="btn btn-primary">Clear</button>
      </div>
    </div>
</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
 $(document).ready(function() 
 {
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
                str += "<div class ='floatLeft' id = 'msg_" + data.from_user_mobile + "_" + data.from_user_name +"'>";
                str += "";
                if(data.msg_type == 'text' || data.msg_type == 'reaction' ){
                  str += "<p style = 'width:400px;word-break: break-word;white-space: normal !important;margin-bottom:4px;color:#1a5276;font-size:18px;font-weight:570'>"+ data.msg_data +"</p>";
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

                let spDate = data.created_at.split(" ");
                let urTime = convertTime(spDate[1]);
                let urDate = checkToday(spDate[0]) ? "" : spDate[0];

                str +=  "<p style='margin-bottom:4px;color:#4a235a;font-size:16px;font-weight:560'>" +data.from_user_name + "</p>";
                str +=  "<p style='margin-bottom:4px;color:#4a235a;font-size:16px;font-weight:560'>" +data.from_user_mobile + "&nbsp;&nbsp;&nbsp;&nbsp;" +  urDate + " " + urTime +   "</p>";
                str += "</div>";
                
                i++;
              });
              $('#what_data').html(str);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
    }

    $(document).on('click', '.floatLeft', function(event){ 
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
               $('#fr_name').html("Name : " + response.urName);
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


     


});
</script>
    
</body>
</html>