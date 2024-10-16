@extends('layouts.aspirant')
@section('styles')  
    <meta http-equiv="refresh" content="30" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Exam Registered User Details</h6>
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
                @php($exmType = base64_encode($examType))
                <?php $dwnUrl  = url('/')."/aspirant/plan/reg-user/download/".$plnCode."/".$exmCode."/".$examType; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/reg-user/one')}}">Back</a>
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
              <!--
              <div class="row mt-1">
                  <div class="col-lg-12">
                    <div class="card z-index-2">
                      <div class="card-header pb-0">
                        <h6>Users Overview</h6>
                        <p class="text-sm">
                          <i class="fa fa-arrow-up text-success"></i>
                          <span class="font-weight-bold">4% more</span> in 2022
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
            -->

              <h5>PAID USER LIST</h5>
              <table id = "data_table" class="table table-striped align-items-center mb-0">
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

 <!--<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
  <link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />-->

<script>
$(document).ready(function() 
{

  //let table = new DataTable('#data_table');
  //loadData();
  /*  setTimeout(
      function() 
      {
         loadData();
      }, 5000);*/
  

      function loadData()
      {
         var examCode = $('#exam_code').val();
         var planCode = $('#plan_code').val();
         //alert(examCode + "--"+planCode);
          $.ajaxSetup({
              headers: { 'X-CSRF-Token' : $('meta[name=_token]').attr('content') }
          });
          jQuery.ajax({
              url:'https://vidhvaa.co.in/panel/aspirant/plan/reg-user/chart',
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
                  //alert(xhr.responseText);
              }
          });
      }

     
}); 
</script>
@stop