@extends('layouts.school_new')
@section('styles')  
    <style type="text/css">
      p { font-size: 14px !important; }
      td { font-size: 14px !important; }
          .card-1 { background:#ffffff;padding: 5px 5px; max-width: 360px; border:0px; border-radius: 20px; margin: 3px auto; }
          .highlight { font-weight: bold; color: #294; }
          .shadow1 { box-shadow: 0 5px 10px rgba(154,160,185,.05), 0 15px 40px rgba(166,173,201,.2); }
          .shadow2 { box-shadow: 0 7px 30px -10px rgba(150,170,180,0.5); }
         
          
    </style>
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
                  <h6 class="mb-0">Schedule Exam Question View</h6>
                </div>
              
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/school-v2/schedule/question/create/".base64_encode($examCode)."/".base64_encode($langCode); ?>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{$dwnUrl}}">Add Question</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/question/view/one')}}">Back</a>
                </div>
              </div>

              <br>

             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive p-0">
                <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pattern</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Seconds</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Ans</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Explanation</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($scheduleQuestions as $codes)
                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->sh_ques_id }} </td>
                            <td>{{ $codes->sh_order }}</td>
                            <td>{{ $codes->sh_pattern }}</td>
                            <td>{{ $codes->sh_seconds }}</td>
                            <td>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_question !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_ans_1 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_ans_2 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_ans_3 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_ans_4 !!}</div><br>
                            </td>
                            <td>{{ $codes->sh_correct_ans }}</td>
                            <td><div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->sh_explain !!}</div></td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='edit_{{base64_encode($codes->sh_ques_id)}}'>
                                    <i class="fas fa-edit" style="font-size: 20px;"></i>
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
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js" integrity="sha512-9DkJEmXbL/Tdj8b1SxJ4H2p3RCAXKsu8RqbznEjhFYw0cFIWlII+PnGDU2FX3keyE9Ev6eFaDPyEAyAL2cEX0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/school-v2/schedule/question/edit/" + code;
        }

       
        
    });
}); 
</script>
@stop