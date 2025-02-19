@extends('layouts.bible')
@section('styles')  
    <meta http-equiv="refresh" content="25" > 
    <style type="text/css">
      .big-font{font-size:15px !important}
      .bg-first{background-color: #1a5276 !important}
      .bg-second{background-color: #5b2c6f !important}
      .bg-third{background-color: #0c5947 !important}
      .bg-four{background-color: #424949 !important}
      .txt-white{color:#FFFFFF !important}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Jesus: The Messenger</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketting</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-4">
<div class="row">

<!-- First Column -->
<div class="col-sm-12 col-xs-12 col-md-8 col-lg-8">
  <div class="row">
      <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card"><a class="btn bg-first big-font txt-white" href ="{{url('bible/digital/mongo/enquiry/one')}}">Enquired Users</a></div>
      </div>
      <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card"><a class="btn bg-first big-font txt-white" href ="{{url('bible/digital/mongo/enquiry/register/one')}}">Enquired Subscribed Users</a></div>
      </div>
      <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card"><a class="btn bg-first big-font txt-white" href ="{{url('bible/digital/mongo/enquiry/notregister/one')}}">Enquired Not Subscribed Users</a></div>
      </div>
      
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
          <div class="card"><a class="btn bg-first txt-white big-font" href ="{{url('bible/plan/subscribe/view/one')}}">Plan Subscribed Users</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-second txt-white big-font" href ="{{url('bible/digital/app/not/download/one')}}">App Not Download Users</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-second txt-white big-font" href ="{{url('bible/digital/razor/failed/one')}}">RazorPay-Failed Users</a></div>
        </div>
  
    </div>
    <br>
    <div class="row">
         <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-second txt-white big-font" href ="{{url('bible/digital/app/failed/one')}}">Application-Failed Users</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-second txt-white big-font" href ="{{url('bible/digital/autoopen/view/one')}}">Plan Auto Open Result</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-third txt-white big-font" href ="{{url('bible/enquiry/all/view')}}">Plan Open</a></div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-third txt-white big-font" href ="{{url('bible/plan/instr/view/one')}}">Exam Instructions</a></div>
        </div>
         <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-third txt-white big-font" href ="{{url('bible/plan/exam/result/one')}}">Exam Results</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-third txt-white big-font" href ="{{url('bible/challenge/exam/view-two')}}">30-days challenge Results</a></div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/digital/user/view')}}">User Detail</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/logdetails/adminwise')}}">Log Detail</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/whatsapp/view/one')}}">Whatsapp Messages</a></div>
        </div>
       
    </div>
    <br>
    <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/digital/Whatsapp/send/one')}}">Whatsapp Send</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/digital/node-notification/send/one')}}">Push Notification</a></div>
        </div>
        <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
            <div class="card"><a class="btn bg-four txt-white big-font" href ="{{url('bible/digital/node-whatsapp/send/one')}}">Node WhatsappSend</a></div>
        </div>
    </div>
    <br>
    <div class="row">
        <div class="col-lg-12">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              <h6>Payment Overview</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success"></i>
                <span class="font-weight-bold">4% more</span> in 2022
              </p>
            </div>
            <div class="card-body p-3">
              <div class="chart">
                <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
              </div>
            </div>
          </div>
        </div>
    </div>

</div>

<!-- Second Column -->
<div class="col-sm-12 col-xs-12 col-md-4 col-lg-4">
  <!-- chart data -->
  <div class="row ">
    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
          <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Last Few Payment tried Users</h6>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side">
                  @php($j = 1)
                  @foreach($lastUsers as $usr)
                      <div class="timeline-block mb-3">
                        <span class="timeline-step">
                          @if($usr->payment_status == "true")
                            <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                          @elseif ($usr->payment_status == "false")
                            <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                          @elseif ($usr->payment_status == "PENDING")
                            <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                          @endif
                        </span>
                        <div class="timeline-content">
                          <h6 class="text-dark text-sm font-weight-bold mb-0">{{$usr->user_code}} -{{$usr->user_name}} </h6>
                          <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{$usr->plan_code}} - {{$usr->user_mobile}} -{{$usr->created_at}}</p>
                        </div>
                      </div>
                    @php($j++)
                  @endforeach
              </div>
            </div>
          </div>
      </div>
  </div>
</div>

</div> <!-- End row -->
</div>


@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  loadData();

      function loadData()
      {
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:"{{url('/bible/accounts/get-chart')}}",
              type: 'GET',
              dataType: "json",
              success: function( data ){
                  var res = data[0];
                  var ref = data[1];
                  var ret = data[2];
                  var rev = data[3];
                  loadChartData(res, ref, ret, rev);
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }

      function loadChartData(res, ref, ret, rev)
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
                labels: rev,
                datasets: [{
                    label: "Success Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#82E0AA",
                    borderWidth: 3,
                    backgroundColor: gradientStroke1,
                    fill: true,
                    data: res,
                    maxBarThickness: 6

                  },
                  {
                    label: "Failure Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#cb0c9f",
                    borderWidth: 3,
                    backgroundColor: gradientStroke1,
                    fill: true,
                    data: ref,
                    maxBarThickness: 6

                  },
                  {
                    label: "Pending Users",
                    tension: 0.4,
                    borderWidth: 0,
                    pointRadius: 0,
                    borderColor: "#5DADE2",
                    borderWidth: 3,
                    backgroundColor: gradientStroke1,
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


});
</script>
@stop