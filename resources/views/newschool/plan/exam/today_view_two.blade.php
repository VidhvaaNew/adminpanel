@extends('layouts.school_new')
@section('styles')  
    <style type="text/css">
      td {padding:2px 4px !important;}
    </style>
    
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
                  <h6 class="mb-0">Today Exam</h6>
                </div>
                
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/plan/detail/view')}}">View Plan</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/exam/today/view/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Exam Date : {{$examDate}} </label> <br>
                  
                </div>
                <div class="col-6 text-end">
                 
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Plan</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Category</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Sub Category</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Time</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($examDetails as $exam)
                        <tr>
                            <?php 
                               $planName = "";
                               $obj = array_column($planDetails, null, 'plCode')[$exam->plan_code] ?? false;
                               if($obj != false){
                                 $planName = $obj['plName'];
                               }

                                $ctName = (array_key_exists($exam->ct_code, $exCates)) ? $exCates[$exam->ct_code] : ""; 
                                $exName = (array_key_exists($exam->ex_code, $subCates)) ? $subCates[$exam->ex_code] : ""; 

                            ?>
                            <td>{{ $j }}</td>
                            <td id = "id_{{$exam->id}}">{{ $exam->id }}</td>
                            <td id = "pl_{{$exam->id}}" style = "display: none;">{{ base64_encode($exam->plan_code)}}</td>
                            <td id = "pcl_{{$exam->id}}" style = "display: none;">{{ $exam->plan_code}}</td>
                            <td >{{ $exam->plan_code }} - {{$planName}}</td>
                            <td id = "ex_{{$exam->id}}">{{ $exam->schedule_exam_code }}</td>
                            <td>{{ $exam->ct_code }} - {{$ctName}}</td>
                            <td>{{ $exam->ex_code }} - {{$exName}}</td>
                            <td>{{ $exam->exam_time }}</td>
                            <td>{{ $exam->exam_language }}</td>
                            
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id="edit_{{$exam->id}}">
                                    <i class="fa fa-eye fa-2x" aria-hidden="true"></i>
                                </button>&nbsp;&nbsp;&nbsp;

                                <button class='btn btn-sm btn-warning' id="result_{{$exam->id}}">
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
            var plan = $('#pl_' + code).html();
            var type = "SCHEDULE";
            //console.log(code + "--" + plan + "--" + type);
            window.location.href = "<?php echo url('/'); ?>/school-v2/plan/exam/edit/" + plan + "/" + type + "/" + code;
        }

        var eid = gid.split("result_");
        if(eid.length>1)
        {
            var code = eid[1];
            var planCode = $('#pcl_' + code).html();
            var exDate   = code;
            console.log(planCode + "---" + exDate);
            getExamResults(planCode, exDate)
        }
  });

  function getExamResults(planCode, examDate)
  {
      var myForm = document.createElement("FORM");
      myForm.setAttribute("id","TestForm");
      document.body.appendChild(myForm);

      var myInput = document.createElement("INPUT");
      myInput.setAttribute("id","_token");
      myInput.setAttribute("name","_token");
      myInput.setAttribute("type","hidden");
      myInput.setAttribute("value","{{ csrf_token() }}");
      document.getElementById("TestForm").appendChild(myInput);

      var myInput = document.createElement("INPUT");
      myInput.setAttribute("id","plan_code");
      myInput.setAttribute("name","plan_code");
      myInput.setAttribute("type","text");
      myInput.setAttribute("value",planCode);
      document.getElementById("TestForm").appendChild(myInput);

      var myInput = document.createElement("INPUT");
      myInput.setAttribute("id","exam_date");
      myInput.setAttribute("name","exam_date");
      myInput.setAttribute("type","text");
      myInput.setAttribute("value",examDate);
      document.getElementById("TestForm").appendChild(myInput);
   
      // To submit the form: 
      myForm.method = "POST";
      myForm.action = "{{url('school-v2/plan/exam/result/two')}}";  // or "response.php" 
      myForm.submit();
  }
}); 
</script>
@stop