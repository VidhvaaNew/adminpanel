@extends('layouts.school_new')
@section('styles')  
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Razor Pay</h6>
</nav>
@stop
@section('content')
<div class="row">
      <div class="col-12">
        <div class="card mb-4">
          <div class="card-header pb-0">
            <div class="row">
              <div class="col-6 d-flex align-items-center">
                <h6 class="mb-0">Razor Pay Transaction List</h6>
              </div>
              <div class="col-6 text-end">
                <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/accounts/dashboard')}}">Back</a>
              </div>
            </div>
          </div>
          <div class="card-body px-4 pt-2 pb-2">
            <form role="form" method = "GET" action = "{{url('school-v2/accounts/razor/two')}}">
               <div class="row">
                    <div class="col-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($category as $cat)
                                <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                              <option value = ''>-----Select Sub Category-----</option>
                              @foreach($subCategory as $sub)
                                <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Plan Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                             <option value = ''>-----Select Plan-----</option>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>From Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control datepicker" placeholder="YYYY-MM-DD" id = "from_date" name = "from_date">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>To Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control datepicker" placeholder="YYYY-MM-DD" id = "to_date" name = "to_date">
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    
$( document ).ready(function() 
{
    $('#from_date').datetimepicker({
        format: 'YYYY-MM-DD',
       
    });

    $('#to_date').datetimepicker({
        format: 'YYYY-MM-DD',
       
    });

    $(document).on('change', '#ex_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#cat_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
              url:"{{ url('/school-v2/schedule/result/getPlan') }}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode, 'ex_type':'all'},
             
              success: function( data ){
                 $('#plan_code').empty();
                 $('#plan_code').html(data);
                 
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
    

document.addEventListener("DOMContentLoaded", function() {
    flatpickr(".datepicker", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "F j, Y",
      allowInput: true,
      defaultDate: null,
      position: "auto center",
      locale: {
        firstDayOfWeek: 1 // Monday as first day
      }
    });
  });

  </script>
@stop