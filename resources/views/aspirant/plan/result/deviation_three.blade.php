@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan-Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Exam Results - Deviation</h6>
                </div>
                
                <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{base64_encode($examCode)}}" />
                <input type = "hidden" id = "exam_type" name = "exam_type" value = "{{base64_encode($examType)}}" />
                <input type = "hidden" id = "user_code" name = "user_code" value = "{{base64_encode($userCode)}}" />
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/exam/result/deviation/one')}}">Back</a>
                </div>
              </div>

              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <div class="row">
                  <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                      <label>Password </label>
                      <div class="mb-3">
                        <input type = "password" class="form-control" id= "pass_word" name = "pass_word">
                      </div>
                  </div>
              </div>


              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Type</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MARK</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TIME TAKEN</th>
                       
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      <?php 
                        $str = "<tr><td>1</td><td> Exam Result </td><td> ".$examResult->correct_answer ."</td><td>" .$examResult->time_taken. "</td></tr>";
                        $str .= "<tr><td>2</td><td> Original Result </td><td> ".$orgResult->correct_answer ."</td><td>" .$orgResult->time_taken. "</td></tr>";
                        echo $str;
                      ?>
                    </tbody>
                </table>
              </div>

                <br>
                <br>
                @if($examResult->correct_answer != $orgResult->correct_answer)
                <div class="row">
                    <div class="col-6">
                         <button id= "btn_change" class="btn btn-danger font-weight-bold"> Change Mark</button>
                    </div>
                </div>
                @endif
              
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
  $("#btn_change").click(function(){
      var plan = $('#plan_code').val();
      var exam = $('#exam_code').val();
      var type = $('#exam_type').val();
      var code = $('#user_code').val();
      var pwd  = $('#pass_word').val();

      iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'Exam-Deviation', zindex: 999, title: 'Change Marks',
            message: 'Are you sure?',
            position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) { 
                  instance.hide({ transitionOut: 'fadeOut' }, toast, 'button'); 
                  changeMarks(plan, exam, type, code, pwd);
                }, true],
                ['<button>NO</button>', function (instance, toast) { instance.hide({ transitionOut: 'fadeOut' }, toast, 'button'); }],
            ],
            onClosing: function(instance, toast, closedBy){
                console.info('Closing | closedBy: ' + closedBy);
            },
            onClosed: function(instance, toast, closedBy){
                console.info('Closed | closedBy: ' + closedBy);
            }
        });

      
  }); 

  function changeMarks(plan, exam, type, code, pwd){
    $.ajax({
         type:'POST',
         url:"{{url('aspirant/plan/exam/result/deviation/final-change')}}",
         data:{'planCode':plan, 'examCode':exam, 'examType':type, 'userCode':code, 'userPwd':pwd,  "_token": "{{ csrf_token() }}"},
         success:function(response){
            console.log(response);
            if(response.Status) {
               iziToast.success({ title: 'OK', message: 'Successfully Changed!' });
               window.location.reload();
             }
             else {
              iziToast.error({title: 'Error', position: 'center', message: response.Message });
             }
         },
         error:function(result){
            console.log(result);
         }
      });
  }

}); 
</script>
@stop