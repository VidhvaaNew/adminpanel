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
                  <h6 class="mb-0">Exam Results</h6>
                </div>
                @php($plnCode = base64_encode($planCode))
                @php($exmCode = base64_encode($examCode))
                <?php $dwnUrl  = url('/')."/school-v2/schedule/result/download/".$plnCode."/".$exmCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/result/one')}}">Back</a>
                </div>
              </div>

              <br>

               @php ($k = 0)
               @php ($m = 0)
                @foreach($examResults as $result)
                     @if( $oldResults[$result->user_code] == "1")
                        @php ($k++)
                     @endif
                     @if( $oldResults[$result->user_code] != "1")
                        @php ($m++)
                     @endif
                @endforeach

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Exam Name : {{$examName}} </label> <br>
                  <label style="font-size: 18px;"> Exam Date : {{$examDate}} </label> 
                </div>
                <div class="col-6 text-end">
                  <label style="font-size: 18px;"> Old Users : {{$m}} </label> <br>
                  <label style="font-size: 18px;"> New Users : {{$k}} </label> 
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                  <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{base64_encode($examCode)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">LANGUAGE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ANSWER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME TAKEN</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">EXAM COUNT</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TYPE</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($examResults as $result)
                        
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->user_code }}</td>
                            <td>{{ $result->user_name }}</td>
                            <td>{{ $result->user_mobile }}<br>
                            <td>{{ $result->user_email }}</td>
                            <td>{{ $result->user_district }}<BR>
                            {{ $result->user_state }}</td>
                            <td>{{ $result->sh_code }}</td>
                            <td>{{ $result->ln_code === "LN01" ? "TAMIL" : "ENGLISH" }}</td>
                            <td>{{ $result->correct_answer }}</td>
                            <td>{{ $result->time_taken }}</td>
                            <td>{{ $oldResults[$result->user_code] }}</td>
                            <td>{{ $oldResults[$result->user_code] == "1" ? "NEW" : "OLD" }}</td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='view_{{base64_encode($result->user_code)}}'>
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
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/school-v2/schedule/result/individual/" + plan + "/" + exam + "/" + code;
        }

       
        
    });
}); 
</script>
@stop