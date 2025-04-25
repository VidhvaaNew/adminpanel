<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/logo_mini.png')}}">
  <link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
  <title>
    Vidhvaa | Panel
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{asset('assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <!-- Font Awesome Icons -->
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="{{asset('assets/css/nucleo-svg.css')}}" rel="stylesheet" />
  <!-- CSS Files -->
  <link id="pagestyle" href="{{asset('assets/css/soft-ui-dashboard.css?v=1.0.3')}}" rel="stylesheet" />
  <style type="text/css">
    .has-error
    {
      border:1px solid red;
    }
  </style>

</head>

<body class="g-sidenav-show  bg-gray-100">

  <!-- End Navbar -->
  <section class="min-vh-100 mb-8">
    <div class="page-header align-items-start min-vh-50 pt-5 pb-11 m-3 border-radius-lg" style="background-image: url('assets/img/curved-images/curved14.jpg');">
      <span class="mask bg-gradient-dark opacity-6"></span>
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-lg-5 text-center mx-auto">
            <img src="{{asset('assets/img/logos/logo_mini.png')}}" alt="Vidhvaa" />
            <h1 class="text-white mb-2 mt-5">Welcome {{$userName}}!</h1>
            
          </div>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="row mt-lg-n10 mt-md-n11 mt-n10">
        <div class="col-xl-4 col-lg-5 col-md-7 mx-auto">
          <div class="card z-index-0">
            <div class="card-header text-center pt-4">
              <h5>Login</h5>
            </div>
           
            <div class="card-body">
              <form role="form text-left" id = "login-form" action="{{url('login-mode')}}" method="get">
                <input type = "hidden" id = "user_name" name = "user_name" value = "{{$userName}}" />

                <div class="mb-3">
                  <select class="form-control" id = "app_mode" name = "app_mode">
                    <option value="ASPIRANT">ASPIRANT</option>
                    <option value="BIBLE">BIBLE</option>
                    <option value="SCHOOL">SCHOOL</option>
                    <option value="SCHOOL-V2">SCHOOL-V2</option>
                    <option value="DOT-NET-VID-SCH">SCHOOL-APPLICATION (DOT-NET)</option>
                    <option value="QUETIONBANK">QUESTIONBANK</option>
                    <option value="TELECALLING">TELECALLING</option>
                    <option value="CRM">CRM</option>
                    <option value="IPL">IPL</option>
                  </select>
                  <label id="app_mode-error" class="error" for="app_mode" style="color: red;font-size: 1rem !important;"></label>
                </div>

                <div class="mb-3">
                  <select class="form-control" id = "app_category" name = "app_category">
                    <option value="PRODUCTION">PRODUCTION</option>
                    <option value="DEVELOPMENT">DEVELOPMENT</option>
                    <option value="STAGING">STAGING</option>
                  </select>
                  <label id="app_category-error" class="error" for="app_category" style="color: red;font-size: 1rem !important;"></label>
                </div>
               
                <div class="text-center">
                  <button type="submit" class="btn bg-gradient-dark w-100 my-4 mb-2">Submit</button>
                </div>
                
              </form>
            </div> 
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- -------- START FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
  <footer class="footer py-5">
    <div class="container">
      <div class="row">
        
        <div class="col-lg-8 mx-auto text-center mb-4 mt-2">
          <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
            <span class="text-lg fab fa-dribbble"></span>
          </a>
          <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
            <span class="text-lg fab fa-twitter"></span>
          </a>
          <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
            <span class="text-lg fab fa-instagram"></span>
          </a>
          <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
            <span class="text-lg fab fa-pinterest"></span>
          </a>
          <a href="javascript:;" target="_blank" class="text-secondary me-xl-4 me-4">
            <span class="text-lg fab fa-github"></span>
          </a>
        </div>
      </div>
      <div class="row">
        <div class="col-8 mx-auto text-center mt-1">
          <p class="mb-0 text-secondary">
             © <script>
              document.write(new Date().getFullYear())
            </script> Vidhvaa.
          </p>
        </div>
      </div>
    </div>
  </footer>
  <!-- -------- END FOOTER 3 w/ COMPANY DESCRIPTION WITH LINKS & SOCIAL ICONS & COPYRIGHT ------- -->
  <!--   Core JS Files   -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <script src="assets/js/core/popper.min.js"></script>
  <script src="assets/js/core/bootstrap.min.js"></script>
  <script src="assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="assets/js/plugins/smooth-scrollbar.min.js"></script>
  
  <!-- Github buttons -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
  <script src="assets/js/soft-ui-dashboard.min.js?v=1.0.3"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>

  <script type = "text/javascript">
  	$(document).ready(function() 
    {
    	$("#login-form").validate({
          rules: {                      
              user_name : "required",
              user_pwd  : "required",
          },                    
          messages: {
              user_name : "User Name is Empty",
              user_pwd  : "User Password is Empty",
              
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {
              e.preventDefault();
              swal({
                  title: 'Are you sure?',
                  text: "Confirmation Alert",
                  type: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, Submit!'
              }).then((result) => {
                  if (result.value) {
                      form.submit();
                      alert("success");
                  }
                  else
                  {
                      alert("error");
                  }
              });
          }
      });
    });

  </script>
</body>

</html>