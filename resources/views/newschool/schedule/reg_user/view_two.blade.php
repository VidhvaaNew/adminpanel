@extends('layouts.school_new')
@section('styles')  
    <meta http-equiv="refresh" content="10" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Schedule Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Exam Registered User List</h6>
                </div>
                @php($plnCode = base64_encode($planCode))
                @php($exmCode = base64_encode($examCode))
                <?php $dwnUrl  = url('/')."/aspirant/schedule/reg-user/download/".$plnCode."/".$exmCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/reg-user/one')}}">Back</a>
                </div>
              </div>

              <hr>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 14px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 14px;"> Exam Name : {{$examName}} </label> <br>
                  <label style="font-size: 14px;"> Exam Date : {{$examDate}} </label> 
                </div>
                <div class="col-6 text-end">
                  <label style="font-size: 18px;"> Total Users : <span style="font-size: 70px">{{$usersCount}} </span></label> <br>
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                  <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{base64_encode($examCode)}}" />
                </div>
              </div>
              <hr>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <div class="row mt-1">
                  <div class="col-lg-12">
                    <div class="card z-index-2">
                      <div class="card-header pb-0">
                        <h6>Users Overview</h6>
                        <p class="text-sm">
                          <i class="fa fa-arrow-up text-success"></i>
                          <span class="font-weight-bold">4% more</span> in 2021
                        </p>
                      </div>
                      <div class="card-body p-2">
                        <div class="chart">
                          <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>

              <h5>PAID USER LIST</h5>
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER MPIN</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($paidUsers as $result)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->user_code }}</td>
                            <td>{{ $result->user_name }}</td>
                            <td>{{ $result->user_mobile }}</td>
                            <td>{{ $result->user_email }}</td>
                            <td>{{ $result->user_district }}</td>
                            <td>{{ $result->user_state }}</td>
                            <td>{{ $result->user_mpin }}</td>
                            
                            <td>{{ $result->created_at }}</td>
                           
                        </tr>

                        @php ($j++)
                    @endforeach
                   
                  </tbody>
              </table>

              <h5>FREE USER LIST</h5>
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REG NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($examUsers as $result)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->user_code }}</td>
                            <td>{{ $result->user_name }}</td>
                            <td>{{ $result->user_mobile }}</td>
                            <td>{{ $result->user_email }}</td>
                            <td>{{ $result->user_district }}</td>
                            <td>{{ $result->user_state }}</td>
                            <td>{{ $result->user_reg_no }}</td>
                            <td>{{ $result->created_at }}</td>
                           
                        </tr>

                        @php ($j++)
                    @endforeach
                   
                  </tbody>
              </table>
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
    setTimeout(
      function() 
      {
         loadData();
      }, 5000);
  

      function loadData()
      {
         var examCode = $('#exam_code').val();
         var planCode = $('#plan_code').val();
         //alert(examCode + "--"+planCode);
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:'https://vidhvaa.co.in/panel/aspirant/schedule/reg-user/chart',
              type: 'GET',
              data:{"plan_code":planCode, "exam_code":examCode},
              dataType: "json",
              success: function( data ){
                  var res = data[0];
                  var ref = data[1];
                  var ret = data[2];
                  loadChartData(res, ref, ret);
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
                  alert(xhr.responseText);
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
                    label: "Registered Users",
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
                    label: "Paid Users",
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