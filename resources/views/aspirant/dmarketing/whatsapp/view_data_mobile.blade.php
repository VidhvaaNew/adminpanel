<!DOCTYPE html>
<html lang="en">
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
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons"  rel="stylesheet" />
	<link rel="stylesheet" href="{{asset('assets/css/whatsapp-mobile-ui-one.css')}}">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
<!-- Header Tab -->
<header class="header">
    <div class="flex-container flex-content-justify-space-between align-items-center first-row" >
        <div class="item-1"> <img src="{{asset('assets/img/logos/logo_mini.png')}}" style = "height:40px; width:40px;" alt=""> </div>
        <div class="item-2">
          <span>Vidhvaa</span>
        </div>
    </div>
    <div class="flex-container flex-content-justify-space-between align-items-baseline second-row" >
        <div class="item-1 "> <i class="material-icons">&#xe412;</i> </div>
        <div class="item-1 active flex-grow-2 chats-tab">
          <p>chats <span class="badge">2</span></p>
        </div>
        <div class="item-1 flex-grow-2 status-tab" >
          <p> status <span class="notification"></span> </p>
        </div>
        <div class="item-1 flex-grow-2 calls-tab">
          <p> calls </p>
        </div>
    </div>
</header>
<!-- Chart Tab -->
<section>
	<div class="chats-page">
		<div id = "what_data"></div>
            
        <div class="float-btn" id = "btn_back">
          <i class="material-icons">&#xe5c4;</i>
        </div>
    </div>

	<div class="story-page d-none">


		<div class="float-btn">
		  <i class="material-icons">&#xe5c4;</i>
		</div>
	</div>

	<div class="calls-page d-none">


		<div class="float-btn">
		<i class="material-icons">&#xe5c4;</i>
		</div>
	</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$(document).ready(function() 
{

	loadWhatsappData();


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

                str += "<div id = 'msg_" + data.from_user_mobile + "_" + data.from_user_name +"' class='chats-top flex-container  flex-content-justify-space-around align-items-center flex-direction chats' >";
                str += "<div class='item-1 flex-grow-1'><p data-letters='" + strTwo.toUpperCase() + "'></p></div>";
                str += "<div class='item-1  flex-grow-2 middle'><h5>" + data.from_user_name + "</h5>";
                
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

                str += "</div>";
                str += "<div class='item-1  flex-grow-1 text-center'><span class='date'>" +  urDate + " " + urTime + "</span>";
                str += "</div></div>";
                
                i++;
              });
              $('#what_data').html(str);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
    }

    $(document).on('click', '.chats-top', function(event){ 
      event.stopPropagation();
      event.stopImmediatePropagation();
      var gid=this.id;
      var nid=gid.split("_");
      var uMobile = nid[1];
      window.open("https://admin.vidhvaa.co.in/aspirant/digital/whatsapp/view/mobile-two?mobile=" + uMobile,"_self")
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

    document.addEventListener("scroll", () => {
	  if (
	    window.pageYOffset >
	    document.getElementsByClassName("second-row")[0].offsetHeight
	  ) {
	    document.getElementsByClassName("header")[0].classList.add("fixed");
	    document.getElementsByTagName("section")[0].classList.add("section-bottom");
	  } else {
	    document.getElementsByClassName("header")[0].classList.remove("fixed");
	    document
	      .getElementsByTagName("section")[0]
	      .classList.remove("section-bottom");
	  }
	});	

	$("#btn_back").click(function(e){
		e.preventDefault();
        window.open("https://admin.vidhvaa.co.in/aspirant/dashboard","_self")
    }); 

	
});
</script>
</body>
</html>
