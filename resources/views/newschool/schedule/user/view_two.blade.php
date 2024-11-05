@extends('layouts.school_new')
@section('styles')  
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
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
                  <h6 class="mb-0">Schedule Exam User Detail</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/user/change-date-one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <div class="row">
                <div class="col-6 d-flex align-items-center">
                    <div class="table-responsive">
                        <table class="table table-striped">
                          <?php
                            if($userDetail)
                            {
                              echo "<tr><th>CODE<th><td>".$userCode."</td></tr>";
                              echo "<tr><th>NAME<th><td>".$userDetail->user_name."</td></tr>";
                              echo "<tr><th>MOBILE<th><td>".$userDetail->user_mobile."</td></tr>";
                              echo "<tr><th>EMAIL<th><td>".$userDetail->user_email."</td></tr>";
                              echo "<tr><th>FREE REG.NO<th><td>".$userDetail->user_reg_no."</td></tr>";
                              echo "<tr><th>USER TYPE<th><td>".$userType."</td></tr>";
                              echo "<tr><th>REGISTERED DATE<th><td>".$regDate."</td></tr>";
                            }
                          ?>
                        </table>
                    </div>
                </div>
                <div class="col-6 ">
                   <div class="table-responsive">
                        <table class="table table-striped">
                          <?php
                            foreach($examDates as $exam)
                            {
                              echo "<tr><th>PLAN CODE<th><td>".$exam['planCode']."</td></tr>";

                              if(!empty($exam['dates1']))
                              {
                                $j = 1;
                                foreach($exam['dates1'] as $newDate)
                                {
                                   echo "<tr><th>Date ".$j."<th><td>".$newDate['dates']."</td></tr>";
                                   $j++;
                                }
                              }
                            }
                          ?>
                        </table>
                    </div>

                    <br>
                     <div class="table-responsive">
                        <table class="table table-striped">
                          {!! $results !!}
                        </table>
                    </div>
                </div>
              </div>

              

              <form role="form" id = "schedule_form" method = "POST" action = "{{url('school-v2/schedule/user/change-date-three')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="user_code" value="{{ $userCode }}">         
                <div class="row">
                    <div class="col-4">
                        <label>New Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="YYYY-MM-DD" id = "new_date" name = "new_date">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>New Time</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="HH:MM:SS" id = "new_time" name = "new_time">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<?php
  if(session()->has('result'))
  {
      $result  = session('result');
      $status  = $result['output'];
      $message = $result['msg'];
      if($status)
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.success({
                  title: 'OK',
                  position: 'center',
                  backgroundColor: '#cb0c9f',
                  titleColor: '#ffffff',
                  messageColor: '#ffffff',
                  message: '".$message."',
              });
          });
          </script>";
      }
      else 
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.error({
                  title: 'Error!',
                  position: 'center',
                  message: '".$message."',
              });
          });
          </script>";
      }
      session()->forget('result');
  }
?>
<script>
$( document ).ready(function() 
{
    $('#new_date').datetimepicker({
        format: 'YYYY-MM-DD',
       
    });

    $('#new_time').datetimepicker({
        format: 'HH:mm:ss',
       
    });



    $("#schedule_form").validate({
          rules: {                      
              new_date: "required",
              new_time: "required",
          },                    
          messages: {
              new_date: "Please Select Date",
              new_time: "Please Select Time in 24 Hrs Format",
          },                    
          submitHandler: function(form) {
              e.preventDefault();
              swal({
                  title: 'Are you sure?',
                  text: "Confirmation Alert",
                  type: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Yes, Submit!'
              }).then((result) => {
                  if (result.value) {
                      
                      form.submit();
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