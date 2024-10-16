@extends('layouts.school_new')
@section('styles')  
    <meta http-equiv="refresh" content="15" > 
    <style type="text/css">
      .btn-style{
        background-color: #1F618D ;color:white;text-transform: capitalize !important; font-size: 15px;
      }
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Dashboard</h6>
</nav>
@stop
@section('content')

 <div class="container-fluid py-4">
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">New Users</p>
                    <h5 class="font-weight-bolder mb-0" style="font-size: 50px">
                      {{$newUsersCount}}
                      <span class="text-success text-sm font-weight-bolder">today</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md" style="background-image: linear-gradient(310deg, #0000FF 0%, #00FFFF 100%);">
                    <i class="fa fa-user me-sm-1" style="color:   #FFFFFF ;"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Existing Users</p>
                    <h5 class="font-weight-bolder mb-0" style="font-size: 50px">
                      {{$exiUsersCount}}
                      <span class="text-success text-sm font-weight-bolder">today</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md" style="background-image: linear-gradient(310deg, #0000FF 0%, #00FFFF 100%);">
                    <i class="fa fa-user me-sm-1" style="color:   #FFFFFF ;"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Existing Users</p>
                    <h5 class="font-weight-bolder mb-0" style="font-size: 50px">
                      {{$exiUsersFrom}}
                      <span class="text-danger text-sm font-weight-bolder">from 26-02-2022</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md" style="background-image: linear-gradient(310deg, #0000FF 0%, #00FFFF 100%);">
                    <i class="fa fa-user me-sm-1" style="color:   #FFFFFF ;"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <div class="card-body p-3">
              <div class="row">
                <div class="col-8">
                  <div class="numbers">
                    <p class="text-sm mb-0 text-capitalize font-weight-bold">Over All Users</p>
                    <h5 class="font-weight-bolder mb-0" style="font-size: 45px">
                      {{$overAll}}
                      <span class="text-success text-sm font-weight-bolder">From Begining</span>
                    </h5>
                  </div>
                </div>
                <div class="col-4 text-end">
                  <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md" style="background-image: linear-gradient(310deg, #0000FF 0%, #00FFFF 100%);">
                    <i class="fa fa-user me-sm-1" style="color:   #FFFFFF;"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
       
       
      </div>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('school-v2/user/today')}}" >Today Users Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('school-v2/user/date/one')}}">Date-wise New Users Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('school-v2/user/date/exist/one')}}">Date-wise Existing Users Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          
        </div>
      </div>
      <div class="row mt-4">
        
        <div class="col-lg-8">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              <h6>Users Overview</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success"></i>
                <span class="font-weight-bold">4% more</span> in 2021
              </p>
            </div>
            <div class="card-body p-3">
              <div class="chart">
                <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
              </div>
            </div>
          </div>
        </div>

         <div class="col-lg-4">

         <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Last Few Users</h6>
              <p class="text-sm">
                <i class="fa fa-arrow-up text-success" aria-hidden="true"></i>
                <span class="font-weight-bold">24%</span> today
              </p>
            </div>
            <div class="card-body p-3">
              <div class="timeline timeline-one-side">

                @php($j = 1)
                @foreach($lastUsers as $usr)
                    <div class="timeline-block mb-3">
                      <span class="timeline-step">
                        @if($j == 1)
                          <i class="ni ni-bell-55 text-success text-gradient"></i>
                        @elseif ($j == 2)
                          <i class="ni ni-html5 text-danger text-gradient"></i>
                        @elseif ($j == 3)
                          <i class="ni ni-cart text-info text-gradient"></i>
                        @elseif ($j == 4)
                          <i class="ni ni-credit-card text-warning text-gradient"></i>
                        @elseif ($j == 5)
                          <i class="ni ni-key-25 text-primary text-gradient"></i>
                        @endif
                      </span>
                      <div class="timeline-content">
                        <h6 class="text-dark text-sm font-weight-bold mb-0">{{$usr->user_name}}</h6>
                        <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{$usr->user_mobile}} - {{$usr->user_email}} - {{$usr->otp_verified_at}}</p>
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
              url:'chart',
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


   });

    
  </script>
@stop