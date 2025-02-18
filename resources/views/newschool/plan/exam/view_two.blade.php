@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Exam</h6>
                </div>
                
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/school-v2/plan/exam/add/".$planCode; ?>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Add New Exam</a>
                  <!-- <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/plan/detail/view')}}">View Plan</a> -->
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/exam/view/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Plan Name : {{$planName}} </label> <br>
                  <label style="font-size: 18px;"> Subscribe End Date : {{$planSubscribeDate}} </label> 
                </div>
                <div class="col-6 text-end">
                  <label style="font-size: 18px;"> Plan Start Date : {{ $planStartDate}} </label> <br>
                  <label style="font-size: 18px;"> Plan End Date : {{$planEndDate}} </label> <br>
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Title</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Title Tamil</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">SubTitle</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Options</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Shuffle Ques</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($examCodes as $exam)
                        @php($day = date('l', strtotime($exam['examDate'])))
                        <tr>
                            <td>{{ $j }}</td>
                            <td id = "type_{{$exam['id']}}">{{ $exam['type'] }}</td>
                            <td>{{ $exam['code'] }}</td>
                            <td>{{ $exam['name'] }}<br>
                            <td><div class="text-wrap card-1 shadow2" >{!! $exam['subTitle'] !!} 
                            </div> 
                             </td>
                            <td>Exam Date :<b>{{$exam['examDate']}}</b><br>
                                End Time :<b>{{$exam['endTime']}}</b><br>
                                Publish Date: <b>{{$exam['publishDate']}}</b>
                            </td>
                            <td>{{ $day }}</td>
                            <td>
                                Delay result :{{$exam['delayResult']}}<br>
                                Retest Status :{{$exam['retestStatus']}}<br>
                                Missed Msg Status :{{$exam['missedMsgStatus']}}<br>
                                Missed Msg :{{$exam['missedMsg']}}<br>
                                Leaderbard Action :{{$exam['leaderBoardAction']}}<br>
                            </td>
                            <td>{{ $exam['suffleQuestion'] }}</td>
                           
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id="edit_{{$exam['id']}}">
                                    <i class="fa fa-eye fa-2x" aria-hidden="true"></i>
                                </button>
                            </td>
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
        var gid = this.id;
        var nid = gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            var plan = $('#plan_code').val();
            var type = $('#type_' + code).html();
            //console.log(code + "--" + plan + "--" + type);
            window.location.href = "<?php echo url('/'); ?>/school-v2/plan/exam/edit/" + plan + "/" + type + "/" + code;
        }

       
        
    });
}); 
</script>
@stop