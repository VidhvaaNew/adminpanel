@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Daily Task Revision Users</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/digital/enquiry/one')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px">{{$totalCount}} </span></label> 
                </div>
              </div>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                  <div class="chart">
                    <canvas id="chart-line" class="chart-canvas" height="300"></canvas>
                  </div>
                </div>
              </div>


            </div>
            <div class="card-body px-4 pt-2 pb-2">
              
              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($userDetails as $user)
                          <tr>
                              <td>{{ $j }}</td>
                              <td>{{ $user->user_code }}</td>
                              <td> {{ $user->user_name }}</td>
                              <td>{{ $user->user_mobile }}</td>
                              <td>{{ $user->user_email }}</td>
                              <td>{{ $user->user_district }}</td>
                              <td>{{ $user->user_state }}</td>
                              <td>{{ $user->created_at }}</td>
                          </tr>

                          @php ($j++)
                      @endforeach
                     
                    </tbody>
                  </table>
                </div>


            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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
              url:"{{url('/aspirant/digital/daily/exam/chart')}}",
              type: 'GET',
              dataType: "json",
              success: function( data ){
                  var res = data[0];
                  var ref = data[1];
                  
                  loadChartData(res, ref);
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }

      function loadChartData(res, ref)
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
                    label: "Exam written Users",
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