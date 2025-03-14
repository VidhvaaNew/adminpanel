@extends('layouts.aspirant')
@section('styles')  
     <meta http-equiv="refresh" content="35" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Dashboard</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-1">
@if($role->role == "ADMIN" || $role->role == "DMARKETING")
<div class="row">
    <!-- first column -->
    <div class="col-lg-9 mb-md-0 mb-4">
      <div class="row mt-1">
        <div class="col-lg-5 mb-lg-0 mb-2">
          <div class="card z-index-2">
            <div class="card-body p-3">
              <div class="bg-gradient-dark border-radius-lg py-3 pe-1 mb-1">
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
              <h6 class="ms-2 mt-2 mb-0"> {{$planName}} </h6>
              <p class="text-sm ms-2" style="margin-bottom:4px !important"> (<span class="font-weight-bolder">+23%</span>) than last week </p>
              <div class="container border-radius-lg">
                <div class="row">
                  <div class="col-3 py-2 ps-0">
                    <div class="d-flex mb-2">
                      <div class="icon icon-shape icon-xxs shadow border-radius-sm bg-gradient-primary text-center me-2 d-flex align-items-center justify-content-center">
                        <svg width="10px" height="10px" viewBox="0 0 40 44" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>document</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-1870.000000, -591.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(154.000000, 300.000000)">
                                  <path class="color-background" d="M40,40 L36.3636364,40 L36.3636364,3.63636364 L5.45454545,3.63636364 L5.45454545,0 L38.1818182,0 C39.1854545,0 40,0.814545455 40,1.81818182 L40,40 Z" opacity="0.603585379"></path>
                                  <path class="color-background" d="M30.9090909,7.27272727 L1.81818182,7.27272727 C0.814545455,7.27272727 0,8.08727273 0,9.09090909 L0,41.8181818 C0,42.8218182 0.814545455,43.6363636 1.81818182,43.6363636 L30.9090909,43.6363636 C31.9127273,43.6363636 32.7272727,42.8218182 32.7272727,41.8181818 L32.7272727,9.09090909 C32.7272727,8.08727273 31.9127273,7.27272727 30.9090909,7.27272727 Z M18.1818182,34.5454545 L7.27272727,34.5454545 L7.27272727,30.9090909 L18.1818182,30.9090909 L18.1818182,34.5454545 Z M25.4545455,27.2727273 L7.27272727,27.2727273 L7.27272727,23.6363636 L25.4545455,23.6363636 L25.4545455,27.2727273 Z M25.4545455,20 L7.27272727,20 L7.27272727,16.3636364 L25.4545455,16.3636364 L25.4545455,20 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <p class="text-xs mt-1 mb-0 font-weight-bold" id = "plOne"></p>
                    </div>
                    <h4 class="font-weight-bolder" id = "plOneValue"></h4>
                    <div class="progress w-75">
                      <div class="progress-bar bg-dark w-60" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                  <div class="col-3 py-2 ps-0">
                    <div class="d-flex mb-2">
                      <div class="icon icon-shape icon-xxs shadow border-radius-sm bg-gradient-info text-center me-2 d-flex align-items-center justify-content-center">
                        <svg width="10px" height="10px" viewBox="0 0 40 40" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>spaceship</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-1720.000000, -592.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(4.000000, 301.000000)">
                                  <path class="color-background" d="M39.3,0.706666667 C38.9660984,0.370464027 38.5048767,0.192278529 38.0316667,0.216666667 C14.6516667,1.43666667 6.015,22.2633333 5.93166667,22.4733333 C5.68236407,23.0926189 5.82664679,23.8009159 6.29833333,24.2733333 L15.7266667,33.7016667 C16.2013871,34.1756798 16.9140329,34.3188658 17.535,34.065 C17.7433333,33.98 38.4583333,25.2466667 39.7816667,1.97666667 C39.8087196,1.50414529 39.6335979,1.04240574 39.3,0.706666667 Z M25.69,19.0233333 C24.7367525,19.9768687 23.3029475,20.2622391 22.0572426,19.7463614 C20.8115377,19.2304837 19.9992882,18.0149658 19.9992882,16.6666667 C19.9992882,15.3183676 20.8115377,14.1028496 22.0572426,13.5869719 C23.3029475,13.0710943 24.7367525,13.3564646 25.69,14.31 C26.9912731,15.6116662 26.9912731,17.7216672 25.69,19.0233333 L25.69,19.0233333 Z"></path>
                                  <path class="color-background" d="M1.855,31.4066667 C3.05106558,30.2024182 4.79973884,29.7296005 6.43969145,30.1670277 C8.07964407,30.6044549 9.36054508,31.8853559 9.7979723,33.5253085 C10.2353995,35.1652612 9.76258177,36.9139344 8.55833333,38.11 C6.70666667,39.9616667 0,40 0,40 C0,40 0,33.2566667 1.855,31.4066667 Z"></path>
                                  <path class="color-background" d="M17.2616667,3.90166667 C12.4943643,3.07192755 7.62174065,4.61673894 4.20333333,8.04166667 C3.31200265,8.94126033 2.53706177,9.94913142 1.89666667,11.0416667 C1.5109569,11.6966059 1.61721591,12.5295394 2.155,13.0666667 L5.47,16.3833333 C8.55036617,11.4946947 12.5559074,7.25476565 17.2616667,3.90166667 L17.2616667,3.90166667 Z" opacity="0.598539807"></path>
                                  <path class="color-background" d="M36.0983333,22.7383333 C36.9280725,27.5056357 35.3832611,32.3782594 31.9583333,35.7966667 C31.0587397,36.6879974 30.0508686,37.4629382 28.9583333,38.1033333 C28.3033941,38.4890431 27.4704606,38.3827841 26.9333333,37.845 L23.6166667,34.53 C28.5053053,31.4496338 32.7452344,27.4440926 36.0983333,22.7383333 L36.0983333,22.7383333 Z" opacity="0.598539807"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <p class="text-xs mt-1 mb-0 font-weight-bold" id = "plTwo"></p>
                    </div>
                    <h4 class="font-weight-bolder" id = "plTwoValue"></h4>
                    <div class="progress w-75">
                      <div class="progress-bar bg-dark w-90" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                  <div class="col-3 py-2 ps-0">
                    <div class="d-flex mb-2">
                      <div class="icon icon-shape icon-xxs shadow border-radius-sm bg-gradient-warning text-center me-2 d-flex align-items-center justify-content-center">
                        <svg width="10px" height="10px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>credit-card</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(453.000000, 454.000000)">
                                  <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                  <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <p class="text-xs mt-1 mb-0 font-weight-bold" id = "plTee"></p>
                    </div>
                    <h4 class="font-weight-bolder" id = "plTeeValue"></h4>
                    <div class="progress w-75">
                      <div class="progress-bar bg-dark w-30" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                  <div class="col-3 py-2 ps-0">
                    <div class="d-flex mb-2">
                      <div class="icon icon-shape icon-xxs shadow border-radius-sm bg-gradient-warning text-center me-2 d-flex align-items-center justify-content-center">
                        <svg width="10px" height="10px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                          <title>credit-card</title>
                          <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                              <g transform="translate(1716.000000, 291.000000)">
                                <g transform="translate(453.000000, 454.000000)">
                                  <path class="color-background" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z" opacity="0.593633743"></path>
                                  <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                </g>
                              </g>
                            </g>
                          </g>
                        </svg>
                      </div>
                      <p class="text-xs mt-1 mb-0 font-weight-bold" id = "plFour"></p>
                    </div>
                    <h4 class="font-weight-bolder" id = "plFourValue"></h4>
                    <div class="progress w-75">
                      <div class="progress-bar bg-dark w-30" role="progressbar" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                  </div>
                 
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              <h6>App Downloaded Users Overview</h6>
              <p class="text-sm" style="margin-bottom: 4px !important;">
                <i class="fa fa-arrow-up text-success"></i>
                <span class="font-weight-bold">4% more</span> in 2024
              </p>
            </div>
            <div class="card-body p-1">
              <div class="chart">
                <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
              </div>
            </div>
          </div>
        </div>

       
      </div>

      <!----  2.1-->
      <div class="row my-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
          <div class="card">
            
            <div class="card-body px-0" style="padding-top:4px !important; padding-bottom:4px !important;">
               <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-4 text-left"  style="padding-left:15px;">
                   <p>Mission 2025 Whatsapp Enquiries (From 10.03.2025 02:00 PM)</p>
                  <table class="table align-items-center mb-0">
                    <tbody id = "mission_what_body">
                     
                    </tbody>
                  </table>
               </div> 
               <div class="col-sm-14 col-md-12 col-lg-4 text-left"  style="padding-left:15px;">
                 <p>Current Affairs App Demo Exam (From 12.03.2025 07:00 PM)</p>
                  <table class="table align-items-center mb-0">
                    <tbody id = "ca_demo_app_body">
                     
                    </tbody>
                  </table>
              </div>

               <!--<div class="col-sm-12 col-md-12 col-lg-4 text-left"  style="padding-left:15px;">
                 <p>Womens Day App Download Enquiries (From 12.02.2025 07:00 PM)</p>
                  <table class="table align-items-center mb-0">
                    <tbody id = "app_body">
                     
                    </tbody>
                  </table>
               </div> 
                <div class="col-sm-12 col-md-12 col-lg-4 text-left"  style="padding-left:15px;">
                 <p>Demo Exam Details (From 01.03.2025 04:00 PM)</p>
                  <table class="table align-items-center mb-0">
                    <tbody id = "demo_body">
                     
                    </tbody>
                  </table>
               </div> -->

            </div>
          </div>
        </div>
       
      </div>
    </div>

      <!----  2-->
      <div class="row my-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
          <div class="card">
            <div class="card-header " style="padding-top:2px !important; padding-left: 15px !important; padding-right: 15px !important;padding-bottom: 4px !important;">
              <div class="row">
                <div class="col-lg-6 col-7">
                  <h6>Subscriptions</h6>
                  <!--<p class="text-sm" id = "id_over" style="margin-bottom:4px !important;"></p>-->
                </div>
                <div class="col-lg-6 col-5 my-auto text-end">
                  <div class="dropdown float-lg-end pe-4">
                    <a class="cursor-pointer" id="dropdownTable" data-bs-toggle="dropdown" aria-expanded="false">
                      <i class="fa fa-ellipsis-v text-secondary"></i>
                    </a>
                    <ul class="dropdown-menu px-2 py-3 ms-sm-n4 ms-n5" aria-labelledby="dropdownTable">
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Action</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Another action</a></li>
                      <li><a class="dropdown-item border-radius-md" href="javascript:;">Something else here</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body px-0" style="padding-top:4px !important; padding-bottom:4px !important;">
              <div class="table-responsive">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Plans</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Today</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Yesterday</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Deviation</th>
                    </tr>
                  </thead>
                  <tbody id = "tsub_body">
                   
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
       
      </div>

      <!-- 3 -->
      <div class="row">
           <div class="col-lg-12">
          <div class="card z-index-2">
            <div class="card-header " style="padding-left: 15px !important; padding-right:15px !important; padding-bottom: 4px !important; padding-top:4px !important">
              <h6>Today Exams</h6>
              
            </div>
            <div class="card-body p-1">
              <div class="table-responsive">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Exam</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Time</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Question Set</th>
                    </tr>
                  </thead>
                  <tbody id = "tex_body">
                   
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- second column -->
    <div class="col-lg-3 mb-md-0 mb-4">
        <div class="row">
         <div class="col-lg-12 col-md-6">
          <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Whatsapp Replies</h6>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/whatsapp/view/one')}}">Send Message</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/whatsapp/view/individual')}}">Send Individual Msg</a>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side" id = "what_data">
        
              </div>
            </div>
          </div>
        </div>
        </div>
    </div>
</div>
@endif

@if($role->role == "SUPPORT" || $role->role == "TELECALLING")
<div class="row">
    <!-- first column -->
    <div class="col-lg-6 mb-md-0 mb-4">
       <div class="row">
         <div class="col-lg-12 col-md-6">
          <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Whatsapp Replies</h6>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/whatsapp/view/one')}}">Send Message</a>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side" id = "what_data">
        
              </div>
            </div>
          </div>
        </div>
        </div>
    </div>

    <!-- second column -->
    <div class="col-lg-6 mb-md-0 mb-4">
    </div>
</div> <!-- End Support -->
@endif
    
      
      
  <footer class="footer pt-3  ">
    <div class="container-fluid">
      <div class="row align-items-center justify-content-lg-between">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <div class="copyright text-center text-sm text-muted text-lg-start">
            © <script>
              document.write(new Date().getFullYear())
            </script>,
            Vidhva
          </div>
        </div>
        <div class="col-lg-6">
          <ul class="nav nav-footer justify-content-center justify-content-lg-end">
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">Home</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">About Us</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">privacy policy</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link pe-0 text-muted" target="_blank">Terms and Conditions</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</div>

<div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document"  style="width:1250px !important;">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="modal-title-default">Image </h6>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
          <iframe id="iframeModalWindow" height="900px" width="900px" src="" name="iframe_modal"></iframe>
      </div>
    </div>
  </div>
</div>


@stop
@section('scripts')
<script>
   $(document).ready(function() 
   {
      
      loadData();
      loadUserData();
      loadWhatsappData();

    
      function loadData()
      {
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:'get-today-subscribe',
              type: 'GET',
              dataType: "json",
              success: function( response ){
                 if(response.Status)
                 {
                    var result = response.Data;

                    $('#plOne').text(response.cOneTitle);
                    $('#plOneValue').html(response.cOneValue);

                    $('#plTwo').text(response.cTwoTitle);
                    $('#plTwoValue').html(response.cTwoValue);

                    $('#plTee').text(response.cTeeTitle);
                    $('#plTeeValue').html(response.cTeeValue);

                    $('#plFour').text('Whatsapp Enq');
                    $('#plFourValue').html(response.todayWhatsUsers + "/" + response.messageCount);

                    $('#id_over').html("Coupon Applied :"+response.overCoupon + "&nbsp;&nbsp;( + " + response.todayCoupon + " Today )");

                    $('#what_body').html(response.whatEnq);
                    $('#mission_what_body').html(response.missionWhatEnq);
                    $('#ca_demo_app_body').html(response.appDemoWritten);
                    $('#app_body').html(response.appEnq);
                    $('#demo_body').html(response.demoEnq);
            

                    var str = "";
                    var i =0;
                    result.forEach(data => 
                    {
                         var dev = parseFloat( data.tcount) - parseFloat( data.ycount);
                        var neg = false;
                        if(dev < 0){
                          neg = true;
                          dev = Math.abs(dev);
                        }

                        var per1 = 0;
                        var per2 = 0;

                        if (parseFloat(data.tcount) > 0){
                          per1 = parseFloat(dev) / parseFloat(data.ycount);
                          per1 = Math.round((per1 + Number.EPSILON) * 100) / 100;
                          per2 = per1 * 100;
                        }

                        var pr = Math.floor(parseFloat(per2) / 10);
                        pr = pr * 10;
                        


                        str += '<tr><td style="padding:2px !important"><div class="d-flex "><div>';
                        if( (i % 2) == 0){
                          str +='<img src="../assets/img/small-logos/logo-xd.svg" class="avatar avatar-sm me-3" alt="xd"></div>';
                        }
                        else{
                           str +='<img src="../assets/img/small-logos/logo-slack.svg" class="avatar avatar-sm me-3" alt="team7"></div>';
                        }
                        str += '<div class="d-flex flex-column justify-content-center"><h6 class="mb-0 text-sm">';
                        str += data.code + '-' + data.name + '- ' + data.stitle +'</h6></div></div></td>';
                        str += '<td style="padding:2px !important">' + data.tcount +  '</td>';
                        str += '<td style="padding:2px !important" class="align-middle text-center text-sm"> <span class="text-xs font-weight-bold"> ' + data.ycount +' </span></td>';
                        str += '<td style="padding:2px !important" class="align-middle text-center text-sm"> <span class="text-xs font-weight-bold"> ' + data.txcount +' </span></td>';
                        str += '<td style="padding:2px !important" class="align-middle"><div class="progress-wrapper w-75 mx-auto"><div class="progress-info">';
                        str += '<div class="progress-percentage"><span class="text-xs font-weight-bold">' + per2 + '%</span></div></div>'
                        str += '<div class="progress">';
                        if(neg){
                           str += '<div class="progress-bar bg-gradient-danger w-' +  pr  +'" role="progressbar" aria-valuenow="' + per2 +'" aria-valuemin="0" aria-valuemax="100"></div>';
                        }
                        else{
                           str += '<div class="progress-bar bg-gradient-success w-' +  pr  +'" role="progressbar" aria-valuenow="' + per2 +'" aria-valuemin="0" aria-valuemax="100"></div>';
                        }
                       
                        str += '</div></div></td></tr>';
                        i++;
                    });
                    $('#tsub_body').html(str);

                    var result1 = response.examDetail;
                    var stx = "";
                    result1.forEach(data => 
                    {
                        stx += '<tr><th style="padding:3px !important">' + data.pl + "</th>";
                        stx += '<th style="padding:2px !important">' + data.dt + "</th>";
                        stx += '<th style="padding:2px !important">' + data.ec + "</th></tr>";
                    });
                    $('#tex_body').html(stx);

                    callPaymentChart(response.n9, response.n8, response.n7, response.n6, response.n5, response.n4, response.n3, response.n2, response.n1)


                 }
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }

      function callPaymentChart(n9, n8, n7, n6, n5, n4, n3, n2, n1)
      {
           

            var d = new Date(); // today!
            d.setDate(d.getDate() - 8);
            var x9 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 7);
            var x8 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 6);
            var x7 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 5);
            var x6 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 4);
            var x5 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 3);
            var x4 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 2);
            var x3 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            d.setDate(d.getDate() - 1);
            var x2 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            d = new Date();
            var x1 = d.getDate() + "-" + (d.getMonth() + 1) + "-" + d.getFullYear();

            var ctx = document.getElementById("chart-bars").getContext("2d");
            var myChart;


          myChart = new Chart(ctx, {
            type: "bar",
            data: {
              labels: [x9, x8, x7, x6, x5, x4, x3, x2, x1],
              datasets: [{
                label: "Sales",
                tension: 0.4,
                borderWidth: 0,
                borderRadius: 4,
                borderSkipped: false,
                backgroundColor: "#fff",
                data: [n9, n8, n7, n6, n5, n4, n3, n2, n1],
                maxBarThickness: 6
              }, ],
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false,
                }
              },
              interaction: {
                intersect: false,
                mode: 'index',
              },
              scales: {
                y: {
                  grid: {
                    drawBorder: false,
                    display: false,
                    drawOnChartArea: false,
                    drawTicks: false,
                  },
                  ticks: {
                    suggestedMin: 0,
                    suggestedMax: 500,
                    beginAtZero: true,
                    padding: 15,
                    font: {
                      size: 14,
                      family: "Open Sans",
                      style: 'normal',
                      lineHeight: 2
                    },
                    color: "#fff"
                  },
                },
                x: {
                  grid: {
                    drawBorder: false,
                    display: false,
                    drawOnChartArea: false,
                    drawTicks: false
                  },
                  ticks: {
                    display: false
                  },
                },
              },
            },
          });
      }


      function loadUserData()
      {
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:'user/chart',
              type: 'GET',
              dataType: "json",
              success: function( data ){
                  var res = data[0];
                  var ref = data[1];
                  var ret = data[2]
                  loadChartData(res, ref, ret);
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }

      function loadChartData(res, ref, ret)
      {
            var ctx2 = document.getElementById("chart-line").getContext("2d");

            var gradientStroke1 = ctx2.createLinearGradient(0, 230, 0, 50);

            gradientStroke1.addColorStop(1, 'rgba(203,12,159,0.2)');
            gradientStroke1.addColorStop(0.2, 'rgba(72,72,176,0.0)');
            gradientStroke1.addColorStop(0, 'rgba(203,12,159,0)'); //purple colors

            var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);

            gradientStroke2.addColorStop(1, 'rgba(20,23,39,0.2)');
            gradientStroke2.addColorStop(0.2, 'rgba(72,72,176,0.0)');
            gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

            new Chart(ctx2, {
              type: "line",
              data: {
                labels: ref,
                datasets: [{
                    label: "Existing Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#cb0c9f",
                    borderWidth: 3,
                    backgroundColor: gradientStroke1,
                    fill: true,
                    data: res,
                    maxBarThickness: 6

                  },
                  {
                    label: "New Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#3A416F",
                    borderWidth: 3,
                    backgroundColor: gradientStroke2,
                    fill: true,
                    data: ret,
                    maxBarThickness: 6
                  },
                  
                ],
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                  legend: {
                    display: false,
                  }
                },
                interaction: {
                  intersect: false,
                  mode: 'index',
                },
                scales: {
                  y: {
                    grid: {
                      drawBorder: false,
                      display: true,
                      drawOnChartArea: true,
                      drawTicks: false,
                      borderDash: [5, 5]
                    },
                    ticks: {
                      display: true,
                      padding: 10,
                      color: '#b2b9bf',
                      font: {
                        size: 11,
                        family: "Open Sans",
                        style: 'normal',
                        lineHeight: 2
                      },
                    }
                  },
                  x: {
                    grid: {
                      drawBorder: false,
                      display: false,
                      drawOnChartArea: false,
                      drawTicks: false,
                      borderDash: [5, 5]
                    },
                    ticks: {
                      display: true,
                      color: '#b2b9bf',
                      padding: 20,
                      font: {
                        size: 11,
                        family: "Open Sans",
                        style: 'normal',
                        lineHeight: 2
                      },
                    }
                  },
                },
              },
            });

      }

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
                str += '<div class="timeline-block mb-3"><span class="timeline-step">';
                str +='<i class="ni ni-chat-round text-success text-gradient"></i>';
                str += '</span><div class="timeline-content">';
                if(data.msg_type == 'text' || data.msg_type == 'button'){
                  str += '<h6 class="text-dark text-sm font-weight-bold mb-0">'+ data.msg_data +'</h6>';
                }
                else if(data.msg_type == 'reaction'){
                  str += '<h6 class="text-dark text-sm font-weight-bold mb-0">'+ data.msg_data +'</h6>';
                } 
                else if(data.msg_type == 'image'){
                  str += '<button class="btn btn-sm btn-primary" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Image</button>';
                }    
                else if(data.msg_type == 'video'){
                  str += '<button class="btn btn-sm btn-danger" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px">Video</button>';
                } 
                else if(data.msg_type == 'audio'){
                  str += '<button class="btn btn-sm btn-warning" id="view_'+ data.msg_img_id +'" style="margin-bottom:4px !important;padding:4px 8px;color:#000000">Audio</button>';
                }                 
                str += '<p class="text-secondary font-weight-bold text-xs mt-1 mb-0">'+ data.from_user_name + '-' + data.from_user_mobile + '-' + data.created_at +'</p>';
                str += '</div></div>';
                i++;
              });
              $('#what_data').html(str);
            },
            error: function (xhr, b, c) {
                console.log("xhr=" + xhr + " b=" + b + " c=" + c);
            }
        });
     }

     $(document).on('click', '.btn-primary', function(event){ 
        event.stopPropagation();
        event.stopImmediatePropagation();
        var gid=this.id;
        var nid=gid.split("view_");
        var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/image?id=" + nid[1];
        var strWindowFeatures = "location=yes,height=600,width=600,scrollbars=yes,status=yes";
        window.open(url, 'Whatsapp Images', strWindowFeatures);
    });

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