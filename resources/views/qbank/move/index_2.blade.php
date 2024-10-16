@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<form role="form" id = "sh_form" method = "POST" action = "{{url('qbank/question/move/four')}}">
<input type="hidden" name="_token"      value="{{ csrf_token() }}">  
<input type="hidden" name="examPattern" id="examPattern" value="{{ $examPattern }}"> 
<input type="hidden" name="lnCode"      id="lnCode"      value="{{ $lnCode }}"> 
<input type="hidden" name="examCode"    id="examCode"    value="{{ $examCode }}"> 
<input type="hidden" name="startOrder"  id="startOrder"  value="{{ $startOrder }}"> 
<input type="hidden" name="bankCode"    id="bankCode"    value="{{ $bankCode }}"> 
<input type="hidden" name="fromNo"      id="fromNo"      value="{{ $fromNo }}"> 
<input type="hidden" name="toNo"        id="toNo"        value="{{ $toNo }}">   

<div class="card mb-4">
  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center">
        <h6 class="mb-0">Question Move</h6>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('qbank/question/move/one')}}">Back</a>
      </div>
    </div>
    <hr>
    <div class="row">
      <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
        <label style="font-size: 14px;"> Target Exam Parttern : {{$examPattern}} </label> <br>
        <label style="font-size: 14px;"> Target Exam Code : {{$examCode}} </label> <br>
        <label style="font-size: 14px;"> Target Language : {{($lnCode == "LN01") ? "TAMIL" : "ENGLISH"}} </label> <br>
        <label style="font-size: 14px;"> Target Starting Order: {{$startOrder}} </label> 
      </div>
      <div class="col-6 align-items-left">
        <label style="font-size: 14px;"> Source Bank Code : {{$bankCode}} </label> <br>
        <label style="font-size: 14px;"> Source From Number : {{$fromNo}} </label> <br>
        <label style="font-size: 14px;"> Source To Number : {{$toNo}} </label> 
      </div>
    </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
    <table class="table table-striped align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Seconds</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 1</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 2</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 3</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 4</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Ans</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Explanation</th>
        </tr>
      </thead>
      <tbody id="tbl_body">
      @php 
        $j = 1;
        $k = $startOrder;
      @endphp
      @foreach($QuesDetail as $result)        
          <tr>
              <td>{{ $j }}</td>
              <td>{{ ($k++) }}</td>
              <td>{{ $result->qu_seconds }}</td>
              <td><div class="text-wrap " > {!! $result->qu_question !!}</div></td>
              <td><div class="text-wrap " > {!! $result->answer_1 !!}</div></td>
              <td><div class="text-wrap " > {!! $result->answer_2 !!}</div></td>
              <td><div class="text-wrap " > {!! $result->answer_3 !!}</div></td>
              <td><div class="text-wrap " > {!! $result->answer_4 !!}</div></td>
              <td>{{ $result->correct_answer }}</td>
              <td><div class="text-wrap " > {!! $result->qu_explain !!}</div></td>
             
          </tr>
          @php ($j++)
      @endforeach    
      </tbody>
    </table>
    <br>
    <div class="row">
        <div class="col-12 text-center">
             <button type="submit" class="btn btn-primary font-weight-bold">Move Question</button>
        </div>
    </div>
  </div>
</div>
</form>
</div>
</div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<?php
if(session()->has('Result'))
{
    $result  = session('Result');
    $status  = $result['Status'];
    $message = $result['Message'];
    if($status)
    {
        echo "<script>
        $(document).ready(function()  {
            iziToast.success({title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff',
                messageColor: '#ffffff', message: '".$message."'});
        });
        </script>";
    }
    else 
    {
        echo "<script>
        $(document).ready(function()  {
            iziToast.error({ title: 'Error!', position: 'center', message: '".$message."' });
        });
        </script>";
    }
    session()->forget('Result');
}
?>
<script>
$(document).ready(function() 
{
  
  $("#sh_form").validate({
      rules: {   
        examPattern  : "required",
        lnCode     : "required",
        examCode   : "required",
        startOrder : "required",                 
        bankCode   : "required",
        fromNo     : "required",
        toNo       : "required"
      },                    
      messages: {
        examPattern : "Category Code is Empty",
        lnCode     : "Sub Category Code is Empty",
        examCode   : "Exam Code is Empty",
        startOrder : "From Question Bank Code is Empty",                 
        fromNo     : "From Number is Empty",
        toNo       : "To Number is Empty",
        bankCode   : "Starting No is Empty"
      },
      highlight: function(element) {
          $(element).closest('.form-group').addClass('has-error');
      },
      unhighlight: function(element) {
          $(element).closest('.form-group').removeClass('has-error');
      },
      submitHandler: function(form) {
        
          iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once',
            id: 'question', zindex: 999, title: 'Question Move',
            message: 'Are you sure?', position: 'center',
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

  function numbersOnly(e)
  {
    if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190, 32]) !== -1 ||
      (e.keyCode == 65 && ( e.ctrlKey === true || e.metaKey === true ) ) || 
      (e.keyCode >= 35 && e.keyCode <= 40)) {
        // let it happen, don't do anything
        return;
    }
    // Ensure that it is a number and stop the keypress
    if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
      e.preventDefault();
    }
  }

}); 
</script>
@stop