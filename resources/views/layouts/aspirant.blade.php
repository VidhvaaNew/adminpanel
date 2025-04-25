<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/apple-icon.png')}}">
  <link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
  <meta name="google" content="notranslate">
  <title>
    Vidhvaa | {{$pageName}}
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{asset('assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/nucleo-svg.css')}}" rel="stylesheet" />

    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css">
  <!-- CSS Files -->
  <link id="pagestyle" href="{{asset('assets/css/soft-ui-dashboard.css')}}" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style type="text/css">
     #overlay {
      position: fixed; /* Sit on top of the page content */
      display: block; /* Hidden by default */
      width: 100%; /* Full width (cover the whole page) */
      height: 100%; /* Full height (cover the whole page) */
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(60, 138, 255, 0.1); /* Black background with opacity */
      opacity: 0.5;
      z-index: 2; /* Specify a stack order in case you're using a different order for other elements */
      
  }
    .spinner {
       position: absolute;
       background: transparent;;
       left: 50%;
       top: 50%;
       height:70px;
       width:70px;
       margin:0px auto;
       -webkit-animation: rotation .6s infinite linear;
       -moz-animation: rotation .6s infinite linear;
       -o-animation: rotation .6s infinite linear;
       animation: rotation .6s infinite linear;
       border-left:6px solid rgba(0,174,239,.15);
       border-right:6px solid rgba(0,174,239,.15);
       border-bottom:6px solid rgba(0,174,239,.15);
       border-top:6px solid rgba(0,174,239,.8);
       border-radius:100%;
       z-index: 5000;
    }

    @-webkit-keyframes rotation {
       from {-webkit-transform: rotate(0deg);}
       to {-webkit-transform: rotate(359deg);}
    }
    @-moz-keyframes rotation {
       from {-moz-transform: rotate(0deg);}
       to {-moz-transform: rotate(359deg);}
    }
    @-o-keyframes rotation {
       from {-o-transform: rotate(0deg);}
       to {-o-transform: rotate(359deg);}
    }
    @keyframes rotation {
       from {transform: rotate(0deg);}
       to {transform: rotate(359deg);}
    }
  </style>
   @yield('styles')
</head>

<body class="g-sidenav-show  bg-gray-100">
  <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 " id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="https://vidhvaa.com" target="_blank">
        <img src="{{asset('assets/img/logos/logo_mini.png')}}" class="navbar-brand-img h-100" alt="main_logo">
        <span class="ms-1 font-weight-bold">Vidhvaa</span>
      </a>
    </div>
    <hr class="horizontal dark mt-0">

    <div class="collapse navbar-collapse  w-auto  max-height-vh-100 h-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link  {{  $v === '0' ? 'active' : '' }}" href="{{url('aspirant/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-hat-wizard" style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        

         @if($role->role == "ADMIN" || $role->role == "DMARKETING")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '2' ? 'active' : '' }}" href="{{url('aspirant/user/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '0' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
             <i class="fa-solid fa-book" style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >User Detail</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "TYPING" || $role->role == "MATERIAL" )

        <li class="nav-item">
          <a class="nav-link  {{  $v === '3' ? 'active' : '' }}" href="{{url('aspirant/schedule/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '0' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-sold fa-calendar-days"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Schedule Exam</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "TYPING"|| $role->role == "MATERIAL")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '7' ? 'active' : '' }}" href="{{url('aspirant/online/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '7' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-sold fa-calendar-days"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Online Exam</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link  {{  $v === '8' ? 'active' : '' }}" href="{{url('aspirant/daily/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '8' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-sold fa-calendar-days"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Daily Task</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link  {{  $v === '81' ? 'active' : '' }}" href="{{url('aspirant/model/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '81' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-sold fa-calendar-days"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Model Exam</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "TYPING")
        <li class="nav-item">
          <a class="nav-link  {{  $v === '1' ? 'active' : '' }}" href="{{url('aspirant/material/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '0' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
             <i class="fa-solid fa-book" style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Material</span>
          </a>
        </li>
        @endif

        @if($role->role == "ADMIN" || $role->role == "ACCOUNTS")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '4' ? 'active' : '' }}" href="{{url('aspirant/accounts/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '4' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Accounts</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "TYPING")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '5' ? 'active' : '' }}" href="{{url('aspirant/plan/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '5' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
             
              <i class="far fa-calendar-alt" style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Plans</span>
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link  {{  $v === '6' ? 'active' : '' }}" href="{{url('aspirant/notification/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '6' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
             
              <i class="far fa-calendar-alt" style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Notifications</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "DMARKETING")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '11' ? 'active' : '' }}" href="{{url('aspirant/exams/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '11' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" > Exams </span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "SUPPORT")


        <li class="nav-item">
          <a class="nav-link  {{  $v === '9' ? 'active' : '' }}" href="{{url('aspirant/digital/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '9' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Digital Marketing</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "TYPING")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '10' ? 'active' : '' }}" href="{{url('aspirant/staff/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '10' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Staff</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "WFH")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '10' ? 'active' : '' }}" href="{{url('aspirant/wfh/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '10' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Work From Home</span>
          </a>
        </li>

        @endif

        @if($role->role == "ADMIN" || $role->role == "SUPPORT" || $role->role == "TELECALLING")

        <li class="nav-item">
          <a class="nav-link  {{  $v === '12' ? 'active' : '' }}" href="{{url('aspirant/support/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '12' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Support</span>
          </a>
        </li>

        @endif

         @if($role->role == "ADMIN" || $role->role == "SUPPORT" || $role->role == "TELECALLING")
         <li class="nav-item">
          <a class="nav-link  {{  $v === '14' ? 'active' : '' }}" href="{{url('aspirant/digital/coupon/dashboard')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '14' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-dollar-sign"  style="color: black !important"></i>
            </div>
            <span class="nav-link-text ms-1" >Coupon</span>
          </a>
        </li>
         @endif


         @if($role->role == "ADMIN" || $role->role == "SUPPORT" || $role->role == "TELECALLING")
         <li class="nav-item">
          <a class="nav-link  {{  $v === '15' ? 'active' : '' }}" href="{{url('aspirant/enquiry/dashboard/view')}}">
            <div class="icon icon-shape icon-sm shadow border-radius-md {{ $v === '15' ? 'bg-white':'' }} text-center me-2 d-flex align-items-center justify-content-center">
              <i class="fa-solid fa-hashtag" style="color: black !important"></i>
            </div>
            
            <span class="nav-link-text ms-1" >Enquiry</span>
          </a>
        </li>
         @endif
      </ul>
    </div>
    
  </aside>
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
         @yield('content-nav')
        
        <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
          <div class="ms-md-auto pe-md-3 d-flex align-items-center">
            <div class="btn-group mb-2 mb-md-0 btn-block">
              <button type="button" class="btn btn-outline-primary" onclick="callBibleApp(event)">BIBLE-APP</button>
              <button type="button" class="btn bg-gradient-primary" onclick="callClassmate(event)">CLASSMATE</button>
            </div>
          </div>
          <ul class="navbar-nav  justify-content-end">
            <li class="nav-item d-xl-none ps-3 pe-0 d-flex align-items-center">
              <a href="javascript:;" class="nav-link text-white p-0">
                <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                  <div class="sidenav-toggler-inner">
                    <i class="sidenav-toggler-line bg-dark"></i>
                    <i class="sidenav-toggler-line bg-dark"></i>
                    <i class="sidenav-toggler-line bg-dard"></i>
                  </div>
                </a>
              </a>
            </li>
            <li class="nav-item d-flex align-items-center">
              <a href="{{url('logout')}}" class="nav-link text-body font-weight-bold px-0">
                &nbsp;&nbsp;&nbsp;&nbsp;<i class="fa fa-user me-sm-1"></i>
                <span class="d-sm-inline d-none">Logout</span>
              </a>
            </li>
            
            
          </ul>
        </div>
      </div>
    </nav>
    <!-- End Navbar -->
    <div class="container-fluid py-4">
      
      @yield('content')

      
    </div>
  </main>
  
  <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
  <!--   Core JS Files   -->
  <script src="{{asset('assets/js/core/popper.min.js')}}"></script>
  <script src="{{asset('assets/js/core/bootstrap.min.js')}}"></script>
  <script src="{{asset('assets/js/plugins/perfect-scrollbar.min.js')}}"></script>
  <script src="{{asset('assets/js/plugins/smooth-scrollbar.min.js')}} "></script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }

    function callBibleApp(e){
      e = e || window.event;
      e.preventDefault();
      $.ajax({
         type:'GET',
         url:"{{url('change-app-mode')}}",
         data:{'from_mode':'ASPIRANT', 'to_mode':'BIBLE-APP'},
         success:function(response){
            console.log(response);
            if(response.Status) {
                window.open("https://admin.vidhvaa.co.in/bible/dashboard","_self");
                return false;
            }
            alert('Sorry...');
         },
         error:function(result){
            console.log(result);
         }
      });
    }

    function callClassmate(e){
      e = e || window.event;
      e.preventDefault();
      $.ajax({
         type:'GET',
         url:"{{url('change-app-mode')}}",
         data:{'from_mode':'ASPIRANT', 'to_mode':'CLASSMATE'},
         success:function(response){
            console.log(response);
            if(response.Status) {
                window.open("https://admin.vidhvaa.co.in/school-v2/dashboard","_self");
                return false;
             }
             alert('Sorry...');
         },
         error:function(result){
            console.log(result);
         }
      });
    }

  </script>
  <script src="{{asset('assets/js/plugins/chartjs.min.js')}} "></script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{asset('assets/js/soft-ui-dashboard.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  @yield('scripts')
</body>
</html>