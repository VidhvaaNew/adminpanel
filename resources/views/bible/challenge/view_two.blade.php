@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Challenge - Exam Results</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Challenge Exam Results</h6>
                </div>
              
            
                <div class="col-6 text-end">
                 
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/exam/result/one')}}">Back</a>
                </div>
              </div>

              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
                <table id="data_table" class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>

                        <?php 
                          for($x = 1; $x <= 15; $x++){
                            echo "<th class='text-uppercase text-secondary text-xxs font-weight-bolder'>$x</th>";
                          }

                        ?>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      <?php
                           $str = "";
                           $j=1;
                         foreach($finalData as $dt){
                              $str .= "<tr>";
                               $str .= "<td>" .($j++) . "</td>";
                              $str .= "<td>" .$dt['uCode'] . "</td>";
                              $str .= "<td>" .$dt['uName'] . "</td>";
                              $str .= "<td>" .$dt['uMobile'] . "</td>";
                              $ex  = $dt['exams'];

                              $obj = array_column($ex, null, 'inD')[1] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[2] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[3] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[4] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[5] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[6] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[7] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[8] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[9] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[10] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[11] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[12] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[13] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[14] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }

                              $obj = array_column($ex, null, 'inD')[15] ?? false;
                              if($obj != false){
                                  $str .= "<td>" .$obj['cA'] ."/". $obj['nA'] . "</td>";
                              }
                              else{
                                  $str .= "<td>-</td>";
                              }
                              $str .= "</tr>";
                          }

                          echo $str;

                      ?>
                      
                    
                    </tbody>
                </table>
              </div>
              <br>
              
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
<link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />
<script>
$(document).ready(function() 
{
  //let table = new DataTable('#data_table');
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var type = $('#exam_type').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/bible/plan/exam/result/individual/" + plan + "/" + exam + "/" + code + "/" + type;
        }
    });
}); 
</script>
@stop