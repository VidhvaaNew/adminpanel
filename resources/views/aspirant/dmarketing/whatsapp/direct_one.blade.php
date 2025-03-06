<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Womens Day-Whatsapp Send</title>
    <meta name="theme-color" content="#633974" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/apple-icon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style type="text/css">
        .registration-form{
            padding: 50px 0;
        }

        .registration-form form{
            background-color: #ebdef0;
            max-width: 600px;
            margin: auto;
            padding: 20px 70px;
            border-radius: 30px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.075);
        }

        .registration-form .form-icon{
            text-align: center;
            border-radius: 50%;
            font-size: 40px;
            color: white;
            width: 100px;
            height: 100px;
            margin: auto;
            margin-bottom: 50px;
            line-height: 100px;
        }

        .registration-form .item{
            border-radius: 20px;
            margin-bottom: 25px;
            padding: 10px 20px;
        }

        .registration-form .create-account{
            border-radius: 30px;
            padding: 10px 20px;
            font-size: 18px;
            font-weight: bold;
            background-color: #5b2c6f;
            border: none;
            color: white;
            margin-top: 20px;
        }

        @media (max-width: 576px) {
            .registration-form form{
                padding: 50px 20px;
            }

            .registration-form .form-icon{
                width: 65px;
                height: 65px;
                font-size: 30px;
                line-height: 65px
            }
        }

        * {
            border: 0;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        :root {
            --hue: 223;
            --bg: #633974;
            --fg: hsl(var(--hue),90%,5%);
            --trans-dur: 0.3s;
            font-size: calc(16px + (24 - 16) * (100vw - 320px) / (1280 - 320));
        }
        body {
            background-color: var(--bg);
            color: var(--fg);
            font: 1em/1.5 sans-serif;
            height: 100vh;
            display: grid;
            place-items: center;
            transition: background-color var(--trans-dur);
        }
        main {
            padding: 1.5em 0;
        }
        .ip {
            width: 10em;
            height: 5em;
        }
        .ip__track {
            stroke: hsl(var(--hue),90%,90%);
            transition: stroke var(--trans-dur);
        }
        .ip__worm1,
        .ip__worm2 {
            animation: worm1 2s linear infinite;
        }
        .ip__worm2 {
            animation-name: worm2;
        }

        /* Dark theme */
        @media (prefers-color-scheme: dark) {
            :root {
                --bg: hsl(var(--hue),90%,5%);
                --fg: hsl(var(--hue),90%,95%);
            }
            .ip__track {
                stroke: hsl(var(--hue),90%,15%);
            }
        }

        /* Animation */
        @keyframes worm1 {
            from {
                stroke-dashoffset: 0;
            }
            50% {
                animation-timing-function: steps(1);
                stroke-dashoffset: -358;
            }
            50.01% {
                animation-timing-function: linear;
                stroke-dashoffset: 358;
            }
            to {
                stroke-dashoffset: 0;
            }
        }
        @keyframes worm2 {
            from {
                stroke-dashoffset: 358;
            }
            50% {
                stroke-dashoffset: 0;
            }
            to {
                stroke-dashoffset: -358;
            }
        }
        div.loading{
          position: fixed;
          top: 0;
          left: 0;
          right:0;
            bottom:0;
          width: 100%;
          height: 100%;
          vertical-align: middle;
          text-align: center;
          background-color: rgba(16, 16, 16, 0.5);
        }

        svg{
            max-height: 100%;
            max-width: 100%;
            width: auto;
            height: auto;
            position: absolute;
            top: 0;
            bottom: 0;
            left: 0;
            right: 0;
            margin: auto;
        }

        @-webkit-keyframes uil-ring-anim {
          0% {
            -ms-transform: rotate(0deg);
            -moz-transform: rotate(0deg);
            -webkit-transform: rotate(0deg);
            -o-transform: rotate(0deg);
            transform: rotate(0deg);
          }
          100% {
            -ms-transform: rotate(360deg);
            -moz-transform: rotate(360deg);
            -webkit-transform: rotate(360deg);
            -o-transform: rotate(360deg);
            transform: rotate(360deg);
          }
        }
    </style>
</head>

<body>
    <!-- Loader -->
    <div id = "id_loader" class="loading" style="display: none;">
        <svg class="ip" viewBox="0 0 256 168" width="168px" height="84px" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <linearGradient id="grad1" x1="0" y1="0" x2="1" y2="0">
                    <stop offset="0%" stop-color="#5ebd3e" />
                    <stop offset="33%" stop-color="#ffb900" />
                    <stop offset="67%" stop-color="#f78200" />
                    <stop offset="100%" stop-color="#e23838" />
                </linearGradient>
                <linearGradient id="grad2" x1="1" y1="0" x2="0" y2="0">
                    <stop offset="0%" stop-color="#e23838" />
                    <stop offset="33%" stop-color="#973999" />
                    <stop offset="67%" stop-color="#009cdf" />
                    <stop offset="100%" stop-color="#5ebd3e" />
                </linearGradient>
            </defs>
            <g fill="none" stroke-linecap="round" stroke-width="16">
                <g class="ip__track" stroke="#ddd">
                    <path d="M8,64s0-56,60-56,60,112,120,112,60-56,60-56"/>
                    <path d="M248,64s0-56-60-56-60,112-120,112S8,64,8,64"/>
                </g>
                <g stroke-dasharray="180 656">
                    <path class="ip__worm1" stroke="url(#grad1)" stroke-dashoffset="0" d="M8,64s0-56,60-56,60,112,120,112,60-56,60-56"/>
                    <path class="ip__worm2" stroke="url(#grad2)" stroke-dashoffset="358" d="M248,64s0-56-60-56-60,112-120,112S8,64,8,64"/>
                </g>
            </g>
        </svg>
    </div>
    <!-- Registration Form -->
    <div class="registration-form">
        <form>
            <div class="form-icon">
                <img src="{{asset('assets/img/logos/logo_mini.png')}}" class="navbar-brand-img h-100" alt="main_logo">
            </div>
            <div class="form-group">
                <label>Select Template</label>
                <select class="form-control item" id= "template_name" name = "template_name" style="height:50px !important">
                    <option value = ''>-----Select Template-----</option>
                    @foreach($templateDetail as $cat)
                        @if($cat['name'] == "womens_day_2025_landing_page")
                            <option value = "{{$cat['name']}}" selected>{{$cat['name']}}</option>
                        @else
                            <option value = "{{$cat['name']}}">{{$cat['name']}}</option>
                        @endif
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" class="form-control item" id="user_pwd" placeholder="*****">
            </div>
            <div class="form-group">
                <label>Mobile No</label>
                <input type="number" class="form-control item" id="mobile_no" placeholder="98--------">
            </div>
            <br>
            <div class="form-group">
                <button type="button" id = "btn_send" class="btn btn-block create-account">Send Message</button>
            </div>
        </form>
    </div>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
$(document).ready(function(){

    $("#btn_send").click(function(){
        
        var templ  = $("#template_name").val();
        var pwd    = $("#user_pwd").val();
        var mobile = $("#mobile_no").val();

        if(templ == ""){
            Swal.fire({ title: 'Error!', text: 'Please select Template!', icon: 'error', confirmButtonText: 'Cool' });
            return false;
        }

        if(pwd == ""){
            Swal.fire({ title: 'Error!', text: 'Please Enter Password!', icon: 'error', confirmButtonText: 'Cool' });
            return false;
        }

        if(mobile == ""){
            Swal.fire({ title: 'Error!', text: 'Please Enter Mobile No!', icon: 'error', confirmButtonText: 'Cool' });
            return false;
        }

        Swal.fire({
              title: "Are you sure?", text: "send Template to "+mobile, icon: "warning",
              showCancelButton: true, confirmButtonColor: "#3085d6", cancelButtonColor: "#d33", confirmButtonText: "Yes, Send it!"
            }).then((result) => {
              if (result.isConfirmed) {
                    sendMsg(templ, pwd, mobile);
              }
            });

    }); 

    function startLoader(){
         document.getElementById('id_loader').style.display = 'block';
    }

    function stopLoader(){
        document.getElementById('id_loader').style.display = 'none';
    }


    function sendMsg(templ, pwd, mobile){
        startLoader();
        $.ajax({
            url: '/whatsapp-direct-send-msg',
            type: 'POST',
            data: {_token: "{{ csrf_token() }}", 'template' : templ, 'user_pwd' : pwd, 'user_mobile' : mobile},
            dataType: 'JSON',
            
            success: function (response) { 
                console.log(response);
                stopLoader();
                if(response.Status){
                    Swal.fire({ title: 'Success', text: response.Message, icon: 'success', confirmButtonText: 'Cool' });
                }
                else{
                    Swal.fire({ title: 'Failure', text: response.Message, icon: 'error', confirmButtonText: 'Cool' });
                }
            },
            error: function (data) { 
                console.log(data);
                stopLoader();
                Swal.fire({ title: 'Error!', text: data, icon: 'error', confirmButtonText: 'Cool' });
            }
        }); 
    }
})
</script>
</body>
</html>
