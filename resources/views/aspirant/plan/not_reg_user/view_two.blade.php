@extends('layouts.aspirant_without_nav')
@section('styles')  
<style>

.bg-white {
        flex: 0 0 auto;
        width: 100%;
    }

    #searchBtn {
      margin-bottom: 0rem;
    }
  </style>
    <meta http-equiv="refresh" content="120" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Exam Not Registered User Details</h6>
  
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header" style="margin-top:10px !important; padding:10px !important">
              <div class="row">
              <h6 class="mb-0">Exam Not Registered User List - <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/exam/users')}}">Back</a>
                  <label style="font-size: 16px;"> Exam Date : {{$examDate}} - Plan Code : {{$planCode}}</label>

              </h6>
              <div class="col-md-9 col-lg-6 p-1 border rounded shadow bg-white">
                
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3 w-100">                
                        <div class="form-group mb-0 flex-grow-1">
                            <input class="form-control form-control-sm  fs-3" id="mobile_no" type="text" placeholder="Enter Mobile No..." style="min-width: 200px;">
                        </div>

                        <div class="d-flex align-items-center ms-4">
                        <button class="btn btn-primary btn-sm px-4 fs-5" id="searchBtn">Submit</button>
                        </div>
                        <!-- User Details Section -->
                        <div class="d-flex align-items-center ms-4">
                            <label class="me-2 mb-0 fw-bold text-dark fs-5">Name:</label>
                            <span class="fw-bold text-primary fs-5 user_name">---</span>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                            <label class="me-2 mb-0 fw-bold text-dark fs-5">RegNo:</label>
                            <span class="fw-bold text-primary fs-5 regNo">---</span>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                            <label class="me-2 mb-0 fw-bold text-dark fs-5">Mpin:</label>
                            <span class="fw-bold text-primary fs-5 mpin">---</span>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                            <label class="me-2 mb-0 fw-bold text-dark fs-5">&nbsp;</label>
                            <span class="fw-bold text-primary fs-5 ">&nbsp;</span>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                            <label class="me-2 mb-0 fw-bold text-dark fs-5">&nbsp;</label>
                            <span class="fw-bold text-primary fs-5 ">&nbsp;</span>
                        </div>
                        <div class="d-flex align-items-center ms-4">
                          <label style="font-size: 18px;">  <span style="font-size: 70px">{{$listNo}}/{{$usersCount}}</span></label> <br>
                          <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                          <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{base64_encode($examCode)}}" />
                        </div>
                    </div>
                    </div>
                </div>
                @php($plnCode = base64_encode($planCode))
                @php($exmCode = base64_encode($examCode))
                @php($exmType = base64_encode($examType))
                <?php $dwnUrl  = url('/')."/aspirant/plan/not-reg-user/download/".$plnCode."/".$exmCode."/".$examType;?>        
              </div>
             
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

              
              <table id="data_table" class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REGISTER NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER MPIN</th>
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
                            <td style="font-size:25px !important;padding:4px">{{ $result->user_mobile }}</td>
                            <td>{{ $result->user_email }}</td>
                            <td>{{ $result->user_district }}</td>
                            <td>{{ $result->user_state }}</td>
                            <td>{{ $result->register_no }}</td>
                            <td>{{ $result->user_mpin }}</td>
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
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
  <link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />
<script>
$(document).ready(function() 
{
  // let table = new DataTable('#data_table');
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
                  alert(xhr.responseText);
              }
          });
      }

      $("#searchBtn").click(function() {
        var query = $("#mobile_no").val().trim();
        var planCode = $('#plan_code').val();

        if (query === "") {
            alert("Please enter a number!");
            return;
        }

        $.ajax({
            url: "{{url('aspirant/get/user/details')}}", // Change to your API or backend URL
            type: "POST",
            data: { search: query, plan_code:planCode },
            beforeSend: function() {
                $("#searchBtn").text("Searching...").prop("disabled", true);
            },
            success: function(response) {
                $("#result").html("<div class='alert alert-success'>Users Found: " + response.user + "</div>");
                $(".user_name").text(response.user.user_name); // Update total users dynamically
                $(".regNo").text(response.user.register_no);
                $(".mpin").text(response.user.user_mpin);
            },
            error: function() {
                $("#result").html("<div class='alert alert-danger'>Error fetching data!</div>");
            },
            complete: function() {
                $("#searchBtn").text("Submit").prop("disabled", false);
            }
        });
    });

     
}); 
</script>
@stop