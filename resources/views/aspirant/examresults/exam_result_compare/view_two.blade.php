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
                  <h6 class="mb-0">ScheduleExam vs Exam Result</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/subscribe/view/one')}}">Back</a>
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
              <table id="data_table" class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CORRECT ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CORRECTED ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">RESULT</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">WORNG ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">EXACT WRONG ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">RESULT</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">NOT ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">EXCAT NOT ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">RESULT</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($results as $res)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $res->user_code }}</td>
                            <td>{{ $res->user_name }}</td>
                            <td>{{ $res->user_mobile }}</td>
                            <td>{{ $res->correct_answer }}</td>
                            <td>{{ $res->new_answer }}</td>
                            <td>{{ $res->result }}</td>
                            <td>{{ $res->wrong_answer }}</td>
                            <td>{{ $res->new_wrong_ans}}</td>
                            <td>{{ $res->correct_result}}</td>
                            <td>{{ $res->not_answer}}</td>
                            <td>{{ $res->res_notans}}</td>
                            <td>{{ $res->not_ans_result}}</td>
                        </tr>
                        @php ($j++)
                    @endforeach
                   
                  </tbody>
                </table>
              </form>
              </div>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')

<!-- <script>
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
</script> -->
@stop