@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Based Exam View</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/plan/dashboard')}}">Dashboard</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/plan/exam/view/one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0" >
                        <thead>
                          <tr>
                            <th>NO</th>
                            <th>Plan</th>
                            <th>Group</th>
                            <th>Date & Tags</th>
                            <th>Action</th>
                          </tr>
                        </thead>
                        <tbody id="tbl_body" >
                            <?php
                                $stringValue = "";
                                $j = 1;
                                foreach($planExamDetail as $planExam)
                                {
                                    $stringValue .= "<tr>";
                                    $stringValue .= "<td>".$j."</td>";
                                    $stringValue .= "<td>".$planExam->plan_code."<br>";
                                    $stringValue .= "".$planExam->plan_name." <br> ";
                                    $stringValue .= "".$planExam->sub_title."</td>";
                                    $stringValue .= "<td>".$planExam->group_name."</td>";
                                    $stringValue .= "<td>Start &nbsp; :".$planExam->plan_start_date."<br>";
                                    $stringValue .= "End&nbsp;&nbsp;&nbsp;&nbsp; :".$planExam->plan_end_date."<br>";
                                    $stringValue .= "Subscribe:".$planExam->plan_subscribe_date."<br>";
                                    $stringValue .= "One :".$planExam->tag_one."<br>";
                                    $stringValue .= "Two :".$planExam->tag_two."</td>";
                                    $stringValue .= "<td> <button class='btn btn-outline-danger' id='view_".$planExam->plan_code."' title='Plan Exam Edit'>
                                                <i class='fa fa-eye fa-2x'></i>
                                            </button>&nbsp;&nbsp;&nbsp;";

                                    $stringValue .= "<button class='btn btn-outline-danger' id='json_".$planExam->plan_code."' title='Plan Exam download'>
                                                <i class='fas fa-download'></i>
                                            </button>&nbsp;</td></tr>";
                                    $stringValue .= "</tr>";

                                    $j++;

                                }

                                echo $stringValue;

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
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
          e.preventDefault();
          var gid=this.id;
          var nid=gid.split("view_");
          if(nid.length>1)
          {
              var code = nid[1];
              window.location.href = "<?php echo url('/'); ?>/school/plan/exam/view/three/" + code;
          }

          var nid1=gid.split("json_");
          if(nid1.length>1)
          {
              var code = nid1[1];
             
              //alert(code + "---" + planCode + "---" + type);
              swal({
                  title: 'Are you sure?',
                  text: "Confirmation Alert",
                  type: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, Download it!'
                  }).then((result) => {
                  if (result.value) {                        
                      window.location.href = "<?php echo url('/'); ?>/school/plan/detail/view/four/" + code;
                  }
                  else
                  {
                      swal("Cancelled", "Sorry...", "error");
                  }
              });
          }

          
          
      });

}); 
</script>
@stop