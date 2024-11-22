@extends('layouts.aspirant')
@section('styles')  
   <style>
        .ticket-image {
            width: 100%;
            height: auto;
            transition: transform 0.3s ease;
        }

        .ticket-image:hover {
            transform: scale(1.2);
        }
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plans</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">ScheduleExam vs Exam Result</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/exams/result-compare')}}">Back</a>
                </div>
              </div>
              <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;">  </label> <br>
                  <label style="font-size: 18px;"> Date : {{@$date}} </label> <br>
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode(@$planCode)}}" />
                  <input type = "hidden" id = "exam_code" name = "exam_code" value = "{{(@$examCode)}}" />
                </div>
                <div class="col-6 text-end">
                  
                </div>
              </div>
              <br>
              <div class="table-responsive">
             
              <table id="data_table" class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">USER NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TICKET CATEGORY</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TICKET REASON</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">TICKET IMAGE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CREATED AT</th>
                      
                      <!-- <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ACTION</th> -->
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    @php ($j = 1)
                    @foreach($results as $res)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $res->user_name }}</td>
                            <td>{{ $res->user_mobile }}</td>
                            <td>{{ $res->ticket_category }}</td>
                            <td>{{ $res->ticket_reason }}</td>
                            <td><img src="{{ $res->ticket_image_url }}" alt="Ticket Image"  class="ticket-image img-fluid" onclick="openModal('{{ $res->ticket_image_url }}')"/></td>
                            <td>{{ $res->created_at }}</td>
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
 <!-- Modal -->
 <div id="myModal" class="modal">
     <div class="modal-content">
         <span class="close" onclick="closeModal()">&times;</span>
         <img id="modalImage" src="" alt="Ticket Image" class="img-fluid">
     </div>
 </div>

@stop
@section('scripts')

<script>

$(document).ready(function() {
$(".modify1").click(function(){
 var userCode = $(this).data('user-code');
 var cAns = $(this).data('correct-ans');
 var wAns = $(this).data('wrong-ans');
 var nAns = $(this).data('not-ans');
 var tt = $(this).data('time-taken');
 var pCode = $(this).data('not-ans');
 var eCode = $('#exam_code').val();

        jQuery.ajax({
            url:"{{url('aspirant/result/update')}}",
              type: 'GET',
              data:{'correct_ans':cAns,
                    'wrong_ans':wAns,
                    'not_ans':nAns,
                    'user_code':userCode,
                    'time_taken':tt,
                    'exam_code':eCode,
                    'plan_code':pCode},
             
              success: function( response ){
                  if (response.message) {
                      iziToast.success({
                          title: 'Success!',
                          position: 'center',
                          message: response.message // Display the success message
                      });
                  } else {
                      iziToast.error({
                          title: 'Error!',
                          position: 'center',
                          message: 'An unexpected error occurred.'
                      });
                  }
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });

  
});
}); 


$(document).ready(function() {
$(".modify").click(function(){
 var userCode = $(this).data('user-code');
 var planCode = $(this).data('plan-code');
 var examCode = $(this).data('exam-code');

        jQuery.ajax({
            url:"{{url('aspirant/send/notification')}}",
              type: 'GET',
              data:{
                    'user_code':userCode,
                    'plan_code':planCode,
                    'exam_code':examCode,
                   },
             
              success: function(response) {
                  if (response.message) {
                      iziToast.success({
                          title: 'Success!',
                          position: 'center',
                          message: response.message // Display the success message
                      });
                  } else {
                      iziToast.error({
                          title: 'Error!',
                          position: 'center',
                          message: 'An unexpected error occurred.'
                      });
                  }
              },
              error: function(xhr, status, error) {
                  // Handle errors here
                  iziToast.error({
                      title: 'Error!',
                      position: 'center',
                      message: 'Request failed: ' + error
                  });
              }
          });

  
});
}); 

</script>
@stop