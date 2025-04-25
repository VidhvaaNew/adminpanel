@extends('layouts.aspirant')
@section('styles')  
     
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plans</h6>
</nav>
@stop
@section('content')
<style type="text/css">
      .btn-style{
        background-color: #1F618D ;color:white;text-transform: capitalize !important; font-size: 16px;
      }
    </style>
 <div class="container-fluid py-4">
    
      <div class="row mt-4">
       
       
      </div>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/detail/view')}}">Plan Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/exam/view/one')}}">Plan Exams</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/subscribe/view/one')}}">Subscribed Users</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/exam/result/one')}}">Exam Results</a>
          </div>
        </div>
      </div>
      <br>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/reg-user/one')}}">Exam Registered User</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/not-reg-user/viewOne')}}">Not Registered User</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/enquiry/all/view')}}">All Plan Open for Web Payment</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/instr/view/one')}}">Exam Instructions</a>
          </div>
        </div>
      </div>
      <br>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/schedule/user/change-date-one')}}">Change Date</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/schedule/user/date/one')}}">Registered User Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/schedule/exam/check/one')}}">Exam Question Check</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <!--
            <a class="btn btn-style" href ="{{url('aspirant/question/move/one')}}">Move Question</a>
            -->
            <a class="btn btn-style" href ="{{url('aspirant/plan/question/same/move/one')}}">Move Question</a>
          </div>
        </div>
      </div>
      <br>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/schedule/cumulative/one')}}">Cumulative Results</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/renew/entry')}}">Plan Renewal</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/digital/enquiry/one')}}">Plan Enquired Users</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/exam/users')}}">Exam Plan Users</a>
          </div>
        </div>
        
      </div>
       <br>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/plan/exam/result/deviation/one')}}">Deviation</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/leader/board/view')}}">Leader Board Move</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('aspirant/leader/board/check-one')}}">Leader Board Check</a>
          </div>
        </div>
      </div>
      
      <div class="row mt-4">
        <div class="col-lg-8">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              <h6>Plans Overview</h6>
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

         <div class="col-lg-4">

         <div class="card h-100">
            <div class="card-header pb-0">
              <h6>Last Few Plans</h6>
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
                        @if($usr->plan_status == "2")
                          <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                        @elseif ($usr->plan_status == "3")
                          <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                        @elseif ($usr->plan_status == "0")
                          <i class="fa-solid fa-bicycle text-info text-gradient" style="font-size: 26px"></i>
                        @endif
                      </span>
                      <div class="timeline-content">
                        <h6 class="text-dark text-sm font-weight-bold mb-0">{{$usr->plan_code}} -{{$usr->plan_name}} </h6>
                        <p class="text-secondary font-weight-bold text-xs mt-1 mb-0">{{$usr->plan_start_date}} - {{$usr->plan_end_date}} -{{$usr->plan_subscribe_date}}</p>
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
              url:"{{url('/aspirant/plan/get-chart')}}",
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