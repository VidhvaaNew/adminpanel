@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Check</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Question Check</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/question/check/one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 1</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 2</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 3</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Ans 4</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Ans</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Explanation</th>
                      
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($questions as $result)
                        @if($examType == "ONLINE")
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->on_ques_id }}</td>
                            <td>{{ $result->on_code }}</td>
                            <td><div class="text-wrap " > {!! $result->on_question !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->on_ans_1 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->on_ans_2 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->on_ans_3 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->on_ans_4 !!}</div></td>
                            <td>{{ $result->on_correct_ans }}</td>
                            
                            <td><div class="text-wrap " > {!! $result->on_explain !!}</div></td>
                           
                        </tr>

                        @php ($j++)
                        @elseif($examType == "SCHEDULE")
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->sh_ques_id }}</td>
                            <td>{{ $result->sh_code }}</td>
                            <td><div class="text-wrap " > {!! $result->sh_question !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->sh_ans_1 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->sh_ans_2 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->sh_ans_3 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->sh_ans_4 !!}</div></td>
                            <td>{{ $result->sh_correct_ans }}</td>
                            
                            <td><div class="text-wrap " > {!! $result->sh_explain !!}</div></td>
                           
                        </tr>

                        @php ($j++)
                        @elseif($examType == "DAILY")
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $result->dy_ques_id }}</td>
                            <td>{{ $result->dy_code }}</td>
                            <td><div class="text-wrap " > {!! $result->dy_question !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->dy_ans_1 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->dy_ans_2 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->dy_ans_3 !!}</div></td>
                            <td><div class="text-wrap " > {!! $result->dy_ans_4 !!}</div></td>
                            <td>{{ $result->dy_correct_ans }}</td>
                            
                            <td><div class="text-wrap " > {!! $result->dy_explain !!}</div></td>
                           
                        </tr>

                        @php ($j++)
                        @endif
                    @endforeach    
                  </tbody>
                </table>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  var i =10;
 
  

  
}); 
</script>
@stop