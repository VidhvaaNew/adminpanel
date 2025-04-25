@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
                @php($exmType = base64_encode($examType))
                @php($exmDate = base64_encode($examDate))
                <?php $dwnUrl  = url('/')."/aspirant/plan/exam/result/excel/".$plnCode."/".$exmCode."/".$exmType."/".$exmDate; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/exam/result/one')}}">Back</a>
                </div>
              </div>

              <br>

               @php ($k = 0)
             
                @foreach($examResults as $result)
                     @php ($k++)
                @endforeach

                @php($m = 0)

                @if($revisionResults != null)
                    @foreach($revisionResults as $result)
                      @php ($m++)
                    @endforeach
                @endif

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Exam Name : {{$examName}} </label> <br>
                  <label style="font-size: 18px;"> Exam Date : {{$examDate}} </label> 
                </div>
                <div class="col-6 text-end">
                  <label style="font-size: 18px;"> Users : {{$k}} </label> <br>
                  
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                  <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{base64_encode($examCode)}}" />
                  <input type = "hidden" id = "exam_type" name = "exam_type" value = "{{base64_encode($examType)}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
                <table id="data_table" class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">LANGUAGE</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ANSWER</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">FINAL MARK</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME (Sec)</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">FINAL TIME</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">DIFF</th>
                        <th class="text-secondary opacity-7">View</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($examResults as $result)

                           <?php
                                $object = array_column($orgResults, null, 'user_code')[$result->user_code] ?? false;
                                $orgMark = "";
                                $orgTime = "";
                                $netNewTime = "";
                                if($object != false){
                                  $orgMark = $object['correct_answer'];
                                  $orgTime = $object['time_taken'];
                                  if($orgTime != "" && $orgTime != "0"){
                                    $netNewTime = floatval($orgTime) / 1000;
                                  }
                                }

                              ?>
                          
                          <tr>
                              <td>{{ $j }}</td>
                              <td>{{ $result->user_code }}</td>
                              <td>{{ $result->user_name }}</td>
                              <td>{{ $result->user_mobile }}<br>
                              <td>{{ $result->user_email }}</td>
                              <td>{{ $result->user_district }}</td>
                              <td>{{ $result->user_state }}</td>
                              <td>{{ $result->ln_code === "LN01" ? "TAMIL" : "ENGLISH" }}</td>
                              <td>{{ $result->correct_answer }}</td>
                              <td>{{ $orgMark }}</td>
                              <td>

                                @php ($netTime = $result->time_taken)
                                @if($result->time_taken != "" && $result->time_taken != "0")
                                    @php ($netTime = floatval($result->time_taken) / 1000)
                                @endif

                                {{ $netTime }} 
                              </td>
                              <td>{{ $netNewTime }}</td>

                              <?php 
                                if($result->correct_answer != $orgMark) {
                                   echo "<td><span class='badge bg-gradient-danger'>DIFF</span></td>";
                                }
                                else {
                                  echo "<td></td>";
                                }

                              ?>

                              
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
              <br>
              <h5> Revision Users - {{$m}}</h5>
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
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">LANGUAGE</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REVISION SCORE</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">STAR COUNT</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @if($revisionResults != null)
                        @foreach($revisionResults as $result)
                            
                            <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $result->user_code }}</td>
                                <td>{{ $result->user_name }}</td>
                                <td>{{ $result->user_mobile }}<br>
                                <td>{{ $result->user_email }}</td>
                                <td>{{ $result->user_district }}</td>
                                <td>{{ $result->user_state }}</td>
                                <td>{{ $result->ln_code === "LN01" ? "TAMIL" : "ENGLISH" }}</td>
                                <td>{{ $result->revision_score }}</td>
                                <td>{{ $result->star_count }}</td>
                            </tr>

                            @php ($j++)
                        @endforeach 
                      @endif   
                    </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<!--  <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
  <link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />  -->

<script>
$(document).ready(function() 
{
  //let table = new DataTable('#data_table');
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var type = $('#exam_type').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/plan/exam/result/individual/" + plan + "/" + exam + "/" + code + "/" + type;
        }
    });
}); 
</script>
@stop