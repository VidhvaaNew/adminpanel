<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Womens Day-Whatsapp Send</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/simple-line-icons/2.4.1/css/simple-line-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css">
    <style type="text/css">
        body{
    background-color: #dee9ff;
}

.registration-form{
    padding: 50px 0;
}

.registration-form form{
    background-color: #fff;
    max-width: 600px;
    margin: auto;
    padding: 50px 70px;
    border-top-left-radius: 30px;
    border-top-right-radius: 30px;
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
    background-color: #5791ff;
    border: none;
    color: white;
    margin-top: 20px;
}

.registration-form .social-media{
    max-width: 600px;
    background-color: #fff;
    margin: auto;
    padding: 35px 0;
    text-align: center;
    border-bottom-left-radius: 30px;
    border-bottom-right-radius: 30px;
    color: #9fadca;
    border-top: 1px solid #dee9ff;
    box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.075);
}

.registration-form .social-icons{
    margin-top: 30px;
    margin-bottom: 16px;
}

.registration-form .social-icons a{
    font-size: 23px;
    margin: 0 3px;
    color: #5691ff;
    border: 1px solid;
    border-radius: 50%;
    width: 45px;
    display: inline-block;
    height: 45px;
    text-align: center;
    background-color: #fff;
    line-height: 45px;
}

.registration-form .social-icons a:hover{
    text-decoration: none;
    opacity: 0.6;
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
    </style>
</head>
<body>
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

       
        
        $.ajax({
            /* the route pointing to the post function */
            url: '/whatsapp-direct-send-msg',
            type: 'POST',
            data: {_token: "{{ csrf_token() }}", 'template' : templ, 'user_pwd' : pwd, 'user_mobile' : mobile},
            dataType: 'JSON',
            
            success: function (data) { 
                console.log(data);
                Swal.fire({ title: 'Success', text: data, icon: 'success', confirmButtonText: 'Cool' });
            },
            error: function (data) { 
                console.log(data);
                //Swal.fire({ title: 'Error!', text: data, icon: 'error', confirmButtonText: 'Cool' });
            }
        }); 

    }); 
})
</script>
</body>
</html>
