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
                  <h6 class="mb-0">Move Results</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "GET" action = "{{url('school-v2/plan/result/move/two')}}">
                

                <div class="row">
                    <div class="col-4">
                        <label>From Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "from_plan_code" name = "from_plan_code">
                             <option value = '-'>-----Select Plan-----</option>
                             @foreach($planDetails as $plan)
                                  <option value = '{{$plan->plan_code}}'>{{$plan->plan_code}} - {{$plan->plan_name}}</option>
                             @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>From Exam Date </label>
                        <div class="mb-3">
                          <select class="form-control" id= "from_exam_date" name = "from_exam_date">
                             
                          </select>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-4">
                        <label>To Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "to_plan_code" name = "to_plan_code">
                             <option value = '-'>-----Select Plan-----</option>
                             @foreach($planDetails as $plan)
                                  <option value = '{{$plan->plan_code}}'>{{$plan->plan_code}} - {{$plan->plan_name}}</option>
                             @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>To Exam Date </label>
                        <div class="mb-3">
                          <select class="form-control" id= "to_exam_date" name = "to_exam_date">
                             
                          </select>
                        </div>
                    </div>
                </div>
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
<script>
$(document).ready(function() 
{
  
  $(document).on('change', '#from_plan_code', function(e){
      var planCode = $(this).val();
      

      if(planCode != '-')
      {
        jQuery.ajax({
              url:"{{url('school-v2/schedule/result/getExamDates')}}",
              type: 'GET',
              data:{'plan_code':planCode},
             
              success: function( data ){
                //alert(data);
                 $('#from_exam_date').empty();
                 $('#from_exam_date').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
      }
  });

   $(document).on('change', '#to_plan_code', function(e){
      var planCode = $(this).val();
      

      if(planCode != '-')
      {
        jQuery.ajax({
              url:"{{url('school-v2/schedule/result/getExamDates')}}",
              type: 'GET',
              data:{'plan_code':planCode},
             
              success: function( data ){
                //alert(data);
                 $('#to_exam_date').empty();
                 $('#to_exam_date').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
      }
  });
}); 
</script>
@stop