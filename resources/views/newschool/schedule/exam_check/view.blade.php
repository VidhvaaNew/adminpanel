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
                  <h6 class="mb-0">Check Exam</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/exam/check/one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

              <div class="row">
                <div class="col-4 ">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tr><th>Exam Title </th><td>{!! $examCodes->exam_name !!}</td></tr>
                            <tr><th>Exam Date </th><td>{{$examDate}}</td></tr>
                            <tr><th>Exam Time </th><td>{{$examCodes->exam_time}}</td></tr>
                            <tr><th>Exam Code </th><td>{{$examCode}}</td></tr>
                            <tr><th>Duplicate Question Id </th>
                              <td> @if($results['dupliStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['dupliError'] !!}
                                   @endif
                              </td>
                            </tr>
                        </table>
                    </div>
                </div>
              </div>

              
              <hr>

              <div class="row">
                <div class="col-6 ">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tr><th>Tamil Questions Count </th><td>{{$tamilCount}}</td></tr>
                            <tr><th>Tamil Questions Seconds </th><td>{{$tamilSeconds}}</td></tr>
                            <tr><th>Tamil Seconds </th>
                              <td> @if($results['taSecStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taSecError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Tamil Order </th>
                              <td> @if($results['taOrdStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taOrdError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Tamil Pattern </th>
                              <td> @if($results['taPatStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taPatError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Tamil Question </th>
                              <td> @if($results['taQueStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taQueError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Answer 1 </th>
                              <td> @if($results['taa1Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taa1Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Answer 2 </th>
                              <td> @if($results['taa2Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taa2Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Answer 3 </th>
                              <td> @if($results['taa3Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taa3Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>Answer 4 </th>
                              <td> @if($results['taa4Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taa4Error'] !!}
                                   @endif
                              </td>
                            </tr>

                            <tr><th>Correct Answer </th>
                              <td> @if($results['taCuStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taCuError'] !!}
                                   @endif
                              </td>
                            </tr>

                             <tr><th>Explanation </th>
                              <td> @if($results['taExStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['taExError'] !!}
                                   @endif
                              </td>
                            </tr>
                           

                        </table>
                    </div>
                </div>
                <div class="col-6 ">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tr><th>English Questions Count </th><td>{{$englishCount}}</td></tr>
                            <tr><th>English Questions Seconds </th><td>{{$englishSeconds}}</td></tr>
                            <tr><th>English Seconds </th>
                              <td> @if($results['enSecStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enSecError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Order </th>
                              <td> @if($results['enOrdStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enOrdError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Pattern </th>
                              <td> @if($results['enPatStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enPatError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Question </th>
                              <td> @if($results['enQueStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enQueError'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Answer 1 </th>
                              <td> @if($results['ena1Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['ena1Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Answer 2 </th>
                              <td> @if($results['ena2Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['ena2Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Answer 3 </th>
                              <td> @if($results['ena3Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['ena3Error'] !!}
                                   @endif
                              </td>
                            </tr>
                            <tr><th>English Answer 4 </th>
                              <td> @if($results['ena4Status']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['ena4Error'] !!}
                                   @endif
                              </td>
                            </tr>

                            <tr><th>Correct Answer </th>
                              <td> @if($results['enCuStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enCuError'] !!}
                                   @endif
                              </td>
                            </tr>

                            <tr><th>Explanation </th>
                              <td> @if($results['enExStatus']) <i class="fa-solid fa-circle-check text-success text-gradient" style='font-size: 26px'></i>
                                   @else <span> <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                                        {!! $results['enExError'] !!}
                                   @endif
                              </td>
                            </tr>

                        </table>
                    </div>
                </div>
              </div>

              

              

              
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