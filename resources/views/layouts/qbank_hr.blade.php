<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{asset('assets/img/logos/apple-icon.png')}}">
  <link rel="icon" type="image/png" href="{{asset('assets/img/logos/logo_mini.png')}}">
  <title>
    Vidhvaa | {{$pageName}}
  </title>
  <!--     Fonts and icons     -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <!-- Nucleo Icons -->
  <link href="{{asset('assets/css/nucleo-icons.css')}}" rel="stylesheet" />
  <link href="{{asset('assets/css/nucleo-svg.css')}}" rel="stylesheet" />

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

    .h-50{
      width: 50px !important; height: 50px !important;
    }
    .mt-4 {margin-top: 80px !important;}
    .ft-15{font-size: 19px !important;}
  </style>
   @yield('styles')
</head>

<body class="g-sidenav-show" style="background: #DCDFE7 !important">
  
  <main class="main-content position-relative max-height-vh-100 h-100 mt-1 border-radius-lg ">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg blur border-radius-xl top-0 z-index-3 shadow position-absolute my-3 py-2 start-0 end-0 mx-4">
      <div class="container-fluid ps-2 pe-0">
        <a class="navbar-brand m-0" href="https://vidhvaa.com" target="_blank">
            <img src="{{asset('assets/img/logos/logo_mini.png')}}" class="navbar-brand-img h-50 img-fluid" alt="main_logo">
            <span class="ms-1 font-weight-bold">Vidhvaa</span>
        </a>
        <button class="navbar-toggler shadow-none ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#navigation" aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon mt-2">
            <span class="navbar-toggler-bar bar1"></span>
            <span class="navbar-toggler-bar bar2"></span>
            <span class="navbar-toggler-bar bar3"></span>
          </span>
        </button>
        <div class="collapse navbar-collapse" id="navigation">
          <ul class="navbar-nav mx-auto">
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center ft-15 {{  $v === '0' ? 'active' : '' }}" aria-current="page" href="{{url('qbank/dashboard')}}">
               <i class="fa-solid fa-hat-wizard" ></i>Dashboard
              </a>
            </li>
            
            @if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "TYPING")
            <li class="nav-item">
              <a class="nav-link d-flex align-items-center me-2  ft-15 {{  $v === '2' ? 'active' : '' }}" href="{{url('qbank/subject/dashboard')}}">
                <i class="fa-solid fa-book "></i>&nbsp;Subject Detail
              </a>
            </li>
            @endif

            @if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "TYPING")
            <li class="nav-item">
              <a class="nav-link  ft-15 {{  $v === '3' ? 'active' : '' }}" href="{{url('qbank/chapter/dashboard')}}">
                <i class="fa-solid fa-calendar-days"></i>&nbsp;Chapter Detail
              </a>
            </li>
            @endif
            
            @if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "TYPING")
            <li class="nav-item">
              <a class="nav-link  ft-15 {{  $v === '7' ? 'active' : '' }}" href="{{url('qbank/bank/dashboard')}}">
                <i class="fa-solid fa-calendar-days"></i>&nbsp;Question Bank
              </a>
            </li>
            @endif

            @if($role->role == "ADMIN" || $role->role == "DMARKETING" || $role->role == "TYPING")
            <li class="nav-item">
              <a class="nav-link  ft-15 {{  $v === '1' ? 'active' : '' }}" href="{{url('qbank/question/dashboard')}}">
                <i class="fa-solid fa-book"></i>&nbsp;Question
              </a>
            </li>
            @endif
          </ul>
          <ul class="navbar-nav d-lg-flex d-none">
            <li class="nav-item d-flex align-items-center">
              <a class="btn btn-outline-primary btn-sm mb-0 me-2" href="{{url('logout')}}">Logout</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <!-- End Navbar -->
    <div class="container-fluid py-4 mt-4">
      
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
  </script>
  <script src="{{asset('assets/js/plugins/chartjs.min.js')}} "></script>
  <script async defer src="https://buttons.github.io/buttons.js"></script>
  <script src="{{asset('assets/js/soft-ui-dashboard.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  @yield('scripts')
</body>
</html>