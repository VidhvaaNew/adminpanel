@extends('layouts.ipl')
@section('styles')  
     <meta http-equiv="refresh" content="55" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;" style="color:#FFFFFF !important;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active color-txt" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0 color-txt">Dashboard</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-1">
@if($role->role == "ADMIN" || $role->role == "DMARKETING")
<div class="row">
    <div class="col-lg-12 mb-md-0 mb-4">
      <div class="embed-responsive embed-responsive-16by9">
        <iframe class="embed-responsive-item" src="" allowfullscreen></iframe>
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
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/whatsapp/view/new')}}">Send Message</a>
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
                    $('#upsc_what_body').html(response.upscWhatEnq);
                    $('#ca_demo_app_body').html(response.appDemoWritten);
                    $('#app_body').html(response.appEnq);
                    $('#demo_body').html(response.demoEnq);
                    $('#ca_demo_what_body').html(response.caDemoEnquiry);
            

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

                    


                 }
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }


      function loadUserData()
      {
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:'user-chart',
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

            gradientStroke1.addColorStop(1, 'rgba(64, 159, 19,0.2)');
            gradientStroke1.addColorStop(0.2, 'rgba(174, 236, 145,0.0)');
            gradientStroke1.addColorStop(0, 'rgba(64, 159, 19,0)'); //purple colors

            var gradientStroke2 = ctx2.createLinearGradient(0, 230, 0, 50);

            gradientStroke2.addColorStop(1, 'rgba(252, 243, 207, 0.2)');
            gradientStroke2.addColorStop(0.2, 'rgba(255, 233, 142 ,0.0)');
            gradientStroke2.addColorStop(0, 'rgba(20,23,39,0)'); //purple colors

            new Chart(ctx2, {
              type: "line",
              data: {
                labels: ref,
                datasets: [{
                    label: "Subscribed Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#52be80",
                    borderWidth: 3,
                    backgroundColor: gradientStroke1,
                    fill: true,
                    data: res,
                    maxBarThickness: 6

                  },
                  {
                    label: "App downloads",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#f4d03f",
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