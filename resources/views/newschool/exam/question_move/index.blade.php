@extends('layouts.school_new')
@section('styles')  
    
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
                  <h6 class="mb-0">Question Move</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/schedule/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form id = "sh_form" role="form" method = "POST" action = "{{url('school-v2/question/move/two')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = '-'>-----Select Category-----</option>
                              @foreach($category as $cat)
                                <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                              <option value = '-'>-----Select Sub Category-----</option>
                              @foreach($subCategory as $sub)
                                <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id = "exam_type" name = "exam_type">
                              <option value = "-">Select Exam Type</option>
                              <option value = "DAILY">Daily Task</option>
                              <option value = "MODEL">Model Exam</option>
                              <option value = "ONLINE">Online Exam</option>
                              <option value = "SCHEDULE">Schedule Exam</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4" for="ct_code">
                        <label for="exam_code">Select Question Code </label>
                        <select id = "exam_code" name = "exam_code" class="form-control">
                            
                        </select>
                    </div>

                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                      <label>Select Langugae</label>
                      <select class="form-control" id= "from_ln_code" name = "from_ln_code">
                        <option value = "LN01">Tamil</option>
                        <option value = "LN02">English</option>
                      </select>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                     
                    </div>
                </div>

              

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                      <label>From Start Question Order</label>
                      <input type = "text" class="form-control" id = "from_start_order" name = "from_start_order" />
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4 align-items-left">
                      <label>From End Question Order</label>
                      <input type = "text" class="form-control" id = "from_end_order" name = "from_end_order" />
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  $(document).on('change', '#cat_code', function(e){
      var ctCode = $('#cat_code').val();

      if(ctCode == "-" || ctCode == ""){
        $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
      }

      jQuery.ajax({
        url:"{{url('school-v2/get-exam')}}",
          type: 'GET',
          data:{'cat_code':ctCode},
         
          success: function( data ){
             $('#ex_code').empty();
             $('#ex_code').html(data);
             
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $(document).on('change', '#exam_type', function(e){
      var exCode = $('#ex_code').val();
      var ctCode = $('#cat_code').val();
      var exType = $(this).val();

      if(exCode != '-' && ctCode != '-' && exType != '-')
      {
        jQuery.ajax({
            url:"{{ url('school-v2/question/move/get-old-code') }}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode, 'ex_type':exType},
             
              success: function( data ){
                 $('#exam_code').empty();
                 $('#exam_code').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });
      }
      else{
          $('#exam_code').html("<option value='-' selected>---Select Exam Code---</option>");
          
      }
  });

  $("#sh_form").validate({
      rules: {   
        cat_code  : "required",
        ex_code   : "required",
        exam_code : "required",
        exam_type : "required",               
        from_start_order : "required",
        from_end_order   : "required"
      },                    
      messages: {
        cat_code  : "Category Code is Empty",
        ex_code   : "Sub Category Code is Empty",
        exam_code : "Exam Code is Empty",
        exam_type : "From Exam Type is Empty",                 
        move_to   : "To Exam Number Type is Empty",
        from_start_order : "From Starting Number is Empty",
        from_end_order   : "From Ending Number is Empty"
      },
      highlight: function(element) {
          $(element).closest('.form-group').addClass('has-error');
      },
      unhighlight: function(element) {
          $(element).closest('.form-group').removeClass('has-error');
      },
      submitHandler: function(form) {
          
          if(parseInt($('#start_no').val()) > 200) {
            iziToast.error({ title: 'Error!', position: 'center', message: 'Start Number range < 200!'});
            return false;
          }

          iziToast.question({
            timeout: 20000,
            close: false,
            overlay: true,
            displayMode: 'once',
            id: 'question',
            zindex: 999,
            title: 'Hey',
            message: 'Are you sure?',
            position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
         
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                    form.submit();
                }, true],
                ['<button>NO</button>', function (instance, toast) {
         
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
         
                }],
            ],
            onClosing: function(instance, toast, closedBy){
                console.info('Closing | closedBy: ' + closedBy);
            },
            onClosed: function(instance, toast, closedBy){
                console.info('Closed | closedBy: ' + closedBy);
            }
        });
      }
  });

  
}); 
</script>
@stop