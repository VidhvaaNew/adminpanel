@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Leader Board</h6>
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
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/exams/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "POST" action = "{{url('aspirant/leader/board/movedata')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Exams Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_type" name = "exam_type">
                              <option value = '-'>-----Select Exams Type-----</option>
                                <option value = '1'>Online Exam</option>
                                <option value = '2'>Schedule Exam</option>
                                <option value = '3'>Daily Task</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                              <option value = '-'>-----Select Exam Code-----</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                             <option value = '-'>-----Select Plan-----</option>
                             <!-- @foreach($planDetails as $value)
                                <option value = '{{$value->plan_code}}'>{{$value->plan_name . $value->sub_title}}</option>
                              @endforeach -->
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Exam Date </label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_date" name = "exam_date">
                          </select>
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" id="submitBtn" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    @if(session('success'))
        iziToast.success({
            title: 'Success',
            message: "{{ session('success') }}",
            position: 'topRight'
        });
    @endif

    @if(session('warning'))
        iziToast.warning({
            title: 'Warning',
            message: "{{ session('warning') }}",
            position: 'topRight'
        });
    @endif

// Prevent default form submission & show confirmation
$('form').on('submit', function(e) {
        e.preventDefault(); // Stop default form submission

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to move this data to leader board toppers & leader board details?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, Submit!'
        }).then((result) => {
            if (result.isConfirmed) {
                e.target.submit(); // Submit form manually if confirmed
            }
        });
    });

});
</script>
<script>
$(document).ready(function() 
{
  $(document).on('change', '#exam_type', function(e){

      var exType = $(this).val();
      if(exType != '-')
      {
        jQuery.ajax({
            url:"{{url('aspirant/get-exam-code')}}",
              type: 'GET',
              data:{'exam_type':exType},
              success: function( data ){
                console.log(data[0], 'XXX');
                 $('#ex_code').empty();
                 $('#ex_code').html(data[0]);
                 $('#plan_code').empty();
                $('#plan_code').html(data[1]);
                 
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
  
//   $(document).on('change', '#ex_code', function(e){
//       var exCode = $(this).val();
//       var ctCode = $('#cat_code').val();

//       if(exCode != '-' && ctCode != '-')
//       {
//         jQuery.ajax({
//             url:"{{url('aspirant/schedule/result/getPlan')}}",
//               type: 'GET',
//               data:{'cat_code':ctCode, 'ex_code':exCode, 'ex_type':'all'},
             
//               success: function( data ){
//                  $('#plan_code').empty();
//                  $('#plan_code').html(data);
                 
//               },
//               error: function (xhr, b, c) {
//                   console.log("xhr=" + xhr + " b=" + b + " c=" + c);
//               }
//           });
//       }
//       else{
//           $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
//       }
//   });

  $(document).on('change', '#plan_code', function(e){
      var planCode = $(this).val();
      

      if(planCode != '-')
      {
        jQuery.ajax({
              url:"{{url('aspirant/schedule/result/getExamDates')}}",
              type: 'GET',
              data:{'plan_code':planCode},
             
              success: function( data ){
                //alert(data);
                 $('#exam_date').empty();
                 $('#exam_date').html(data);
                 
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