@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Question Move</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/question/move/code/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Exam Code : {{$examCode}} </label> <br>
                  <label style="font-size: 18px;"> From Exam Type : {{$frExamType}} </label> <br>
                  <label style="font-size: 18px;"> Exam Type : {{$examType}} </label> <br>
                  <label style="font-size: 18px;"> Language Code : {{$langCode}} </label> <br>
                  <label style="font-size: 18px;"> QsSeries : {{$qsSeries}} </label> <br>
                </div>
                <div class="col-6 text-end">
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <form role="form" id = "move_form" method = "POST" action = "{{url('school-v2/question/move/code/three')}}">
                  <input type="hidden" name="_token"    value="{{ csrf_token() }}" />
                  <input type="hidden" id = "exam_code"  name="exam_code"  value="{{ $examCode }}">
                  <input type="hidden" id = "exam_type"  name="exam_type"  value="{{ $examType }}">
                  <input type="hidden" id = "from_exam_type"  name="from_exam_type"  value="{{ $frExamType }}">
                  <input type="hidden" id = "lang_code" name="lang_code" value="{{ $langCode }}">
                  <input type="hidden" id = "qs_series" name="qs_series" value="{{ $qsSeries }}">
                  <input type="hidden" id = "codes"   name="codes"   value="{{ $codes }}">
                  

                  <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pattern <br> Seconds</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Option-1</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Option-2</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Option-3</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Option-4</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Ans</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Explanation</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      <?php 

                        $x = 1;
                        $c = 0;
                        $str = "";
                        foreach($examQuestions as $qs)
                        {

                            $qsOrder = $x;
                            $qsCode  = $qsSeries."".$x;

                            $str .= "<tr><td>".($x++)."</td>";
                            $str .= "<td>New Code:".$qsCode."<br>Old Code:".$qs->ques_id. "</td>";
                            $str .= "<td>".$qsOrder."</td>";
                            $str .= "<td >".$qs->qs_pattern."<br>".$qs->qs_seconds."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->qs_question."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->ans_1."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->ans_2."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->ans_3."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->ans_4."</td>";
                            $str .= "<td>".$qs->correct_ans."</td>";
                            $str .= "<td class = 'text-wrap' style = 'width:300px;'>".$qs->qs_explain."</td>";
                            $str .= "</tr>";
                        }
                        echo $str;

                      ?>
                    </tbody>
                  </table>

                  <hr>
                  <div class="row">
                      <div class="col-6">
                           <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                      </div>
                  </div>
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js" integrity="sha512-9DkJEmXbL/Tdj8b1SxJ4H2p3RCAXKsu8RqbznEjhFYw0cFIWlII+PnGDU2FX3keyE9Ev6eFaDPyEAyAL2cEX0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  $("#move_form").validate({
          rules: {                      
              exam_code  : "required",
              exam_type  : "required",
              from_exam_type  : "required",
              lang_code : "required",
              qs_series : "required"
          },                    
          messages: {
              exam_code  : "exam code is required",
              exam_type  : "exam type is required",
              from_exam_type  : "from exam type is required",
              lang_code : "Language code is required",
              qs_series : "Question Series is required"
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {

              iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Hey',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        form.submit();
                       
             
                    }, true],
                    ['<button>NO</button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
             
                    }],
                ],
                onClosing: function(instance, toast, closedBy){
                    console.info('Closing | closedBy: ' + closedBy);
                },
                onClosed: function(instance, toast, closedBy){
                    console.info('Closed | closedBy: ' + closedBy);
                }
            });
          }
      });
}); 
</script>
@stop