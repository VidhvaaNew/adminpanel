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
                  <h6 class="mb-0">Question Move</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/question/move/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Exam Code : {{$examCode}} </label> <br>
                
                </div>
                <div class="col-6 text-end">
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <form role="form" id = "move_form" method = "POST" action = "{{url('school-v2/question/move/three')}}">
                  <input type="hidden" name="_token"    value="{{ csrf_token() }}" />
                  <input type="hidden" id = "cat_code"  name="cat_code"  value="{{ $cateCode }}">
                  <input type="hidden" id = "sub_code"  name="sub_code"  value="{{ $subCode }}">
                  <input type="hidden" id = "exam_type" name="exam_type" value="{{ $examType }}">
                  <input type="hidden" id = "exam_code" name="exam_code" value="{{ $examCode }}">
                  <input type="hidden" id = "ln_code"   name="ln_code"   value="{{ $lnCode }}">
                  <input type="hidden" id = "from_no"   name="from_no"   value="{{ $fromNo }}">
                  <input type="hidden" id = "to_no"     name="to_no"     value="{{ $toNo }}">

                  <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = '-'>-----Select Category-----</option>
                              @foreach($category as $cat)
                                <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                              <option value = '-'>-----Select Sub Category-----</option>
                              @foreach($subCategory as $sub)
                                <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id = "to_exam_type" name = "to_exam_type">
                              <option value = "-">Select Exam Type</option>
                              <option value = "DAILY">Daily Task</option>
                              <option value = "MODEL">Model Exam</option>
                              <option value = "ONLINE">Online Exam</option>
                              <option value = "SCHEDULE">Schedule Exam</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4" for="ct_code">
                        <label for="exam_code">Select Question Code </label>
                        <select id = "to_exam_code" name = "to_exam_code" class="form-control">
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                      <label>Select Langugae</label>
                      <select class="form-control" id= "to_ln_code" name = "to_ln_code">
                        <option value = "LN01">Tamil</option>
                        <option value = "LN02">English</option>
                      </select>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                      <label>To Start Question Order</label>
                      <input type = "text" class="form-control" id = "to_start_order" name = "to_start_order" />
                    </div>
                </div>


                  <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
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
                        @php($str = "")
                        @php($j = 1)
                        @php($quesCode = "")
                        @php($quesOrder = "")
                        @php($quesType = "")
                        @php($quesSec  = "")
                        @php($quesName = "")
                        @php($quesAns1 = "")
                        @php($quesAns2 = "")
                        @php($quesAns3 = "")
                        @php($quesAns4 = "")
                        @php($quesCorr = "")
                        @php($quesExpl = "")
                        @foreach($questionDetails as $question)
                            @if($examType =='DAILY')         
                                @php($quesCode = $question->dy_ques_id)
                                @php($quesOrder = $question->dy_order)
                                @php($quesType  = $question->dy_pattern)
                                @php($quesSec = $question->dy_seconds)
                                @php($quesName = $question->dy_question)
                                @php($quesAns1 = $question->dy_ans_1)
                                @php($quesAns2 = $question->dy_ans_2)
                                @php($quesAns3 = $question->dy_ans_3)
                                @php($quesAns4 = $question->dy_ans_4)
                                @php($quesCorr = $question->dy_correct_ans)
                                @php($quesExpl = $question->dy_explain)
                            @elseif($examType =='MODEL')  
                                @php($quesCode = $question->mq_ques_id)
                                @php($quesOrder = $question->mq_order)
                                @php($quesType = $question->mq_pattern)
                                @php($quesSec  = $question->mq_seconds)
                                @php($quesName = $question->mq_question)
                                @php($quesAns1 = $question->mq_ans_1)
                                @php($quesAns2 = $question->mq_ans_2)
                                @php($quesAns3 = $question->mq_ans_3)
                                @php($quesAns4 = $question->mq_ans_4)
                                @php($quesCorr = $question->mq_correct_ans)
                                @php($quesExpl = $question->mq_explain)
                            @elseif($examType =='ONLINE')  
                                @php($quesCode = $question->on_ques_id)
                                @php($quesOrder = $question->on_order)
                                @php($quesType = $question->on_pattern)
                                @php($quesSec  = $question->on_seconds)
                                @php($quesName = $question->on_question)
                                @php($quesAns1 = $question->on_ans_1)
                                @php($quesAns2 = $question->on_ans_2)
                                @php($quesAns3 = $question->on_ans_3)
                                @php($quesAns4 = $question->on_ans_4)
                                @php($quesCorr = $question->on_correct_ans)
                                @php($quesExpl = $question->on_explain)
                            @elseif($examType =='SCHEDULE')  
                                @php($quesCode = $question->sh_ques_id)
                                @php($quesOrder = $question->sh_order)
                                @php($quesType = $question->sh_pattern)
                                @php($quesSec  = $question->sh_seconds)
                                @php($quesName = $question->sh_question)
                                @php($quesAns1 = $question->sh_ans_1)
                                @php($quesAns2 = $question->sh_ans_2)
                                @php($quesAns3 = $question->sh_ans_3)
                                @php($quesAns4 = $question->sh_ans_4)
                                @php($quesCorr = $question->sh_correct_ans)
                                @php($quesExpl = $question->sh_explain)
                            @endif
                            <tr>
                                <td>{{$j++}}</td>
                                <td><div class="text-wrap" style = "width:100px">
                                    Code    :  {{$quesCode}}<br>
                                    Order   : {{$quesOrder}}<br>
                                    Pattern : {{$quesType}}<br>
                                    Seconds : {{$quesSec}}
                                    </div>
                                </td>
                                <td><div class="text-wrap" style = "width:300px">{!! $quesName !!}</div></td>
                                <td><div class="text-wrap" style = "width:151px">{!! $quesAns1 !!}</div></td>
                                <td><div class="text-wrap" style = "width:151px">{!! $quesAns2 !!}</div></td>
                                <td><div class="text-wrap" style = "width:151px">{!! $quesAns3 !!}</div></td>
                                <td><div class="text-wrap" style = "width:151px">{!! $quesAns4 !!}</div></td>
                                <td><div class="text-wrap" style = "width:75px">{{$quesCorr}}</div></td>
                                <td><div class="text-wrap" style = "width:200px">{!! $quesExpl !!}</div></td>
                            </tr>                               
                        @endforeach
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
  $(document).on('change', '#cat_code', function(e){
      var ctCode = $('#cat_code').val();

      if(ctCode == "-" || ctCode == ""){
        $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
      }

      jQuery.ajax({
        url:"{{url('school-v2/get-exam')}}",
          type: 'GET',
          data:{'cat_code':ctCode},
         
          success: function( data ){
             $('#ex_code').empty();
             $('#ex_code').html(data);
             
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $(document).on('change', '#to_exam_type', function(e){
      var exCode = $('#ex_code').val();
      var ctCode = $('#cat_code').val();
      var exType = $(this).val();

      if(exCode != '-' && ctCode != '-' && exType != '-')
      {
        jQuery.ajax({
            url:"{{ url('school-v2/question/move/get-old-code') }}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode, 'ex_type':exType},
             
              success: function( data ){
                 $('#to_exam_code').empty();
                 $('#to_exam_code').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#exam_code').html("<option value='-' selected>---Select Exam Code---</option>");
          
      }
  });

  $("#move_form").validate({
          rules: {                      
              cat_code  : "required",
              sub_code  : "required",
              exam_code : "required",
              exam_type : "required",
              exam_move : "required",
          },                    
          messages: {
              cat_code  : "Category code is required",
              sub_code  : "Sub Category code is required",
              exam_code : "exam code is required",
              exam_type : "exam type is required",
              exam_move : "exam move to is required",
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