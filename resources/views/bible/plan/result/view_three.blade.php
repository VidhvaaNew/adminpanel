@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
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
                  <h6 class="mb-0">Exam Results</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/exam/result/one')}}">Back</a>
                </div>
              </div>

              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table id="data_table" class="table table-striped align-items-center mb-0" width="100%">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Seconds</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Seconds</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Answer</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Answer</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Result</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">


                    @php ($j = 1)
                    @php ($total = 0)

                    @if($examType == "schedule")

                        @foreach($resultData as $result)

                            @php($code    = $result->qC)
                            @php($userAns = "")
                            @php($status   = false)
                            @php($uSeconds = ($result->uT / 1000))

                            @foreach($examQuestions as $question)
                               @if( $result->qC == $question->sh_ques_id )

                                <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $question->sh_ques_id }}</td>
                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $question->sh_question !!}
                                  </div>
                                </td>
                                <td>{{ $question->sh_seconds }}</td>
                                <td>{{ $uSeconds }}</td>

                                @if($question->sh_correct_ans == "1")
                                    @php($correct = $question->sh_ans_1)
                                @elseif( $question->sh_correct_ans == "2" )
                                    @php($correct = $question->sh_ans_2)
                                @elseif( $question->sh_correct_ans == "3" )
                                    @php($correct = $question->sh_ans_3)
                                @elseif( $question->sh_correct_ans == "4" )
                                    @php($correct = $question->sh_ans_4)
                                @endif

                                @if($result->uA == "1")
                                  @php($userAns = $question->sh_ans_1)
                                @elseif( $result->uA == "2" )
                                  @php($userAns = $question->sh_ans_2)
                                @elseif( $result->uA == "3" )
                                  @php($userAns = $question->sh_ans_3)
                                @elseif( $result->uA == "4" )
                                  @php($userAns = $question->sh_ans_4)
                                @endif

                                @if($result->uA == $question->sh_correct_ans)
                                  @php($status =true)
                                  @php ($total++)
                                @endif

                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $correct !!}
                                  </div>
                                </td>
                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $userAns !!}
                                  </div>
                                </td>
                                <td>{{  $status ? "CORRECT" : "WRONG" }}</td>
                              </tr>


                               @endif

                            @endforeach

                          
                            
                        @php ($j++)
                        @endforeach

                    @endif

                    @if($examType == "online")

                      @foreach($resultData as $result)

                            @php($code    = $result->qC)
                            @php($userAns = "")
                            @php($status  = false)
                            @php($uSeconds = ($result->uT / 1000))

                            @foreach($examQuestions as $question)
                               @if( $result->qC == $question->on_ques_id )

                                <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $question->on_ques_id }}</td>
                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $question->on_question !!}
                                  </div>
                                </td>
                                <td>{{ $question->on_seconds }}</td>
                                 <td>{{ $uSeconds }}</td>

                                @if($question->on_correct_ans == "1")
                                    @php($correct = $question->on_ans_1)
                                @elseif( $question->on_correct_ans == "2" )
                                    @php($correct = $question->on_ans_2)
                                @elseif( $question->on_correct_ans == "3" )
                                    @php($correct = $question->on_ans_3)
                                @elseif( $question->on_correct_ans == "4" )
                                    @php($correct = $question->on_ans_4)
                                @endif

                                @if($result->uA == "1")
                                  @php($userAns = $question->on_ans_1)
                                @elseif( $result->uA == "2" )
                                  @php($userAns = $question->on_ans_2)
                                @elseif( $result->uA == "3" )
                                  @php($userAns = $question->on_ans_3)
                                @elseif( $result->uA == "4" )
                                  @php($userAns = $question->on_ans_4)
                                @endif

                                @if($result->uA == $question->on_correct_ans)
                                  @php($status =true)
                                  @php ($total++)
                                @endif

                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $correct !!}
                                  </div>
                                </td>
                                <td>
                                  <div class="text-wrap" style="width: 320px;"> 
                                    {!! $userAns !!}
                                  </div>
                                </td>
                                <td>{{  $status ? "CORRECT" : "WRONG" }}</td>
                              </tr>


                               @endif

                            @endforeach

                          
                            
                        @php ($j++)
                        @endforeach


                    @endif


                    <tr>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td>Total</td>
                      <td>{{$total}}</td>
                      

                       
                   
                  </tbody>
                </table>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
<link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js"></script>
<script>
  let table = new DataTable('#data_table');
$(document).ready(function() 
{
  
}); 
</script>
@stop