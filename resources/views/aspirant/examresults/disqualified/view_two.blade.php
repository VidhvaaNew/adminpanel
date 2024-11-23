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
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Disqualified List</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/exams/result-compare')}}">Back</a>
                </div>
              </div>
              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{@$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Exam Date : {{@$examDate}} </label> <br>
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode(@$planCode)}}" />
                </div>
                <div class="col-6 text-end">
                  
                </div>
              </div>
              <br>
              <div class="table-responsive">
              <form role="form" id="paid_form" method = "POST" action = "{{url('digital/update/check-result')}}">
                <h4> NOT ATTENDED = {{ $cNot }}</h4>   
              <table id="data_table" class="table table-striped align-items-center mb-0">
                  <input type="hidden" id="not_atn_data" name="not_atn_data" value='@json($notAttend)'>
                  <thead>
                    <tr>
                      <!-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th> -->
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE NO</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($notAttend as $res)
                        <tr>
                            <!-- <td>{{ $j }}</td> -->
                            <td>{{ $res->user_code }}</td>
                            <td>{{ $res->user_name }}</td>
                            <td>{{ $res->user_mobile }}</td>
                        </tr>
                        @php ($j++)
                    @endforeach
                   
                  </tbody>
                  <div class="row">
                      <div class="col-6">
                           <button type="button" id="nattn" class="btn font-weight-bold" style="background-color: pink; border-color: pink;">Disqualify</button>
                      </div>
                  </div>                  
                </table>
                <br><br>
                <h4> SKIPPED = {{ $cSkip }} </h4>
                <table id="data_table" class="table table-striped align-items-center mb-0">
                  <input type="hidden" id="skipped_data" name="skipped_data" value='@json($skipped)'>
                  <thead>
                    <tr>
                      <!-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th> -->
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE NO</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($k = 1)
                    @foreach($skipped as $res)
                        <tr>
                            <!-- <td>{{ $k }}</td> -->
                            <td>{{ $res->user_code }}</td>
                            <td>{{ $res->user_name }}</td>
                            <td>{{ $res->user_mobile }}</td>
                        </tr>
                        @php ($k++)
                    @endforeach
                   
                  </tbody>
                <div class="row">
                    <div class="col-6">
                         <button type="button" id ="skipped" class="btn font-weight-bold" style="background-color: pink; border-color: pink;">Disqualify</button>
                    </div>
                </div>
                </table>
                <br><br>
                <h4> MISSED = {{ $cMis }}</h4>
                <table id="data_table" class="table table-striped align-items-center mb-0">
                  <input type="hidden" id="missed_data" name="missed_data" value='@json($missed)'>
                  <thead>
                    <tr>
                      <!-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th> -->
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE NO</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($l = 1)
                    @foreach($missed as $res)
                        <tr>
                            <!-- <td>{{ $l }}</td> -->
                            <td>{{ $res->user_code }}</td>
                            <td>{{ $res->user_name }}</td>
                            <td>{{ $res->user_mobile }}</td>
                        </tr>
                        @php ($l++)
                    @endforeach
                   
                  </tbody>
                  <div class="row">
                    <div class="col-6">
                       <button type="button" id ="missed" class="btn font-weight-bold" style="background-color: pink; border-color: pink;">Disqualify</button>
                    </div>
                  </div>
                </table>
              </form>
              </div>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')

<script>
    $(document).ready(function() {
      //TO UPDATE USER DETAILS FOR SKIPPED USERS
        $("#skipped").click(function() {

            var skippedData = $("#skipped_data").val();
            var parsedSkippedData = JSON.parse(skippedData);
            $.ajax({
                url: '/toupdate-skipped',
                method: 'POST',
                data: {
                    skipped_data: parsedSkippedData,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                  console.log('Data sent successfully:', response);
                    $('#skipped').prop('disabled', true);
                    if(response.status){alert(response.message); } 
                        else {alert('Failed to deactivate users.');}
                },
                error: function(xhr, status, error) {
                    console.error('An error occurred:', error);
                }
            });
        });

//TO UPDATE USER DETAILS FOR MISSED USERS
        $("#missed").click(function() {

            var missedData = $("#missed_data").val();
            var parsedMissedData = JSON.parse(missedData);
            $.ajax({
                url: '/toupdate-missed',
                method: 'POST',
                data: {
                    missed_data: parsedMissedData,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                  console.log('Data sent successfully:', response);
                    $('#missed').prop('disabled', true);
                    if(response.status){alert(response.message); } 
                        else {alert('Failed to deactivate users.');}
                },
                error: function(xhr, status, error) {
                    console.error('An error occurred:', error);
                }
            });
        });

//TO UPDATE USER DETAILS FOR NOT ATTEND USERS
        $("#nattn").click(function() {

            var naData = $("#not_atn_data").val();
            var parsedNAData = JSON.parse(naData);
            $.ajax({
                url: '/toupdate-nattend',
                method: 'POST',
                data: {
                    notattend_data: parsedNAData,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                  console.log('Data sent successfully:', response);
                    $('#nattn').prop('disabled', true);
                    if(response.status){alert(response.message); } 
                        else {alert('Failed to deactivate users.');}
                },
                error: function(xhr, status, error) {
                    console.error('An error occurred:', error);
                }
            });
          });

    });
</script>
@stop