@extends('layouts.school_result')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Excel Upload</h6>
</nav>
@stop
@section('content')
<style>
  .table td, .table th {
    padding: 8px; /* Adjust as needed */
    vertical-align: middle; /* Centers content vertically */
}

.text-center {
    text-align: center; /* Centers text horizontally */
}

.text-left {
    text-align: left; /* Aligns text to the left */
}
  </style>
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Excel Upload</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-result/result')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
  <thead>
    <tr>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Board Code</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Standard Code</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Medium Code</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Answer</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Wrong Answer</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Not Answer</th>
      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Time Taken</th>
    </tr>
  </thead>
  <tbody>
    <?php
        $str = ""; 
        $count = 0; 
        
        foreach($data as $val){
            $count++;
            $str .= "<tr>";
            $str .= "<td class='text-center'>" . $count . "</td>";
            $str .= "<td class='text-left'>" . $val->user_code . "</td>";
            $str .= "<td class='text-left'>" . $val->user_name . "</td>";
            $str .= "<td class='text-left'>" . $val->board_code . "</td>";
            $str .= "<td class='text-left'>" . $val->standard_code . "</td>";
            $str .= "<td class='text-left'>" . $val->medium_code . "</td>";
            $str .= "<td class='text-center'>" . $val->correct_answer . "</td>";
            $str .= "<td class='text-center'>" . $val->wrong_answer . "</td>";
            $str .= "<td class='text-center'>" . $val->not_answer . "</td>";
            $str .= "<td class='text-center'>" . $val->time_taken . "</td>";
            $str .= "</tr>";
        }

        echo $str;
    ?>
  </tbody>
</table>

                </div>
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
  
  
  
});     
</script>
@stop