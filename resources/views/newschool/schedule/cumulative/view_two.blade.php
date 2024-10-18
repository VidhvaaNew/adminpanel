@extends('layouts.school_new')
@section('styles')  
    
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
                  <h6 class="mb-0">Cumulative Exam Results</h6>
                </div>
                <div class="col-6 text-end">
                   <?php $dwnUrl  = url('/')."/aspirant/schedule/cumulative/download/".base64_encode($planDetail->plan_code); ?>
                   <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/cumulative/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planDetail->plan_code}} </label> <br>
                  <label style="font-size: 18px;"> Plan Name : {{$planDetail->plan_name}} </label> <br>
                </div>
                <div class="col-6 text-end">
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Otp Verified</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Count</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Marks</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Total</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">%</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($userResults as $result)
                        
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result['code'] }}</BR>
                              {{ $result['name'] }}</td>
                            <td>{{ $result['mobile'] }}<br>
                              {{ $result['email'] }}</td>
                            <td>{{ $result['district'] }}<BR>
                            {{ $result['state'] }}</td>
                            <td>{{ $result['verfied'] }}</td>
                            <td>{{ $result['count'] }}</td>
                            <td>
                              <div class="text-wrap" style="width:320px;"> 
                                  <table class="table table-striped align-items-center mb-0">
                                  @for ($z = 0; $z < sizeof($result['marks']); $z++)
                                      @php($ex = $result['marks'][$z])

                                      <tr><td>{{$ex['code']}}</td>
                                          <td>{{$ex['date']}}</td>
                                          @if($ex['mark'] == "-")
                                            <td><i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 15px"></i></td>
                                          @else
                                            <td>{{$ex['mark']}}</td>
                                          @endif
                                      </tr>
                                  @endfor
                                </div>
                              </table>
                            </td>
                            <td>{{ $result['total'] }}</td>
                            <td>{{ $result['netTotal'] }}</td>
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
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/schedule/result/individual/" + plan + "/" + exam + "/" + code;
        }

       
        
    });
}); 
</script>
@stop