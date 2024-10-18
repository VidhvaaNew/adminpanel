@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<form role="form" id = "sh_form" method = "GET" action = "{{url('qbank/question/move/two')}}">
    
    <div class="card mb-4">
    <div class="card-body px-4 pt-2 pb-2">
        <div class="row">
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>TARGET CATEGORY</label>
                <div class="mb-3">
                  <select class="form-control" id= "tar_cat" name = "tar_cat">
                      <option value = 'PROD_ASP'>ASPIRANT-PRODUCTION</option>
                      <option value = 'SCHOOL-V2'>CLASSMATE-PRODUCTION</option>
                  </select>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                
               
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
               
            </div>
        </div>
        <div class="row">
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Exam Pattern</label>
                <div class="mb-3">
                  <select class="form-control" id= "exam_pattern" name = "exam_pattern">
                      <option value = 'DAILY_TASK'>DAILY TASK</option>
                      <option value = 'MODEL_EXAM'>MODEL EXAM</option>
                      <option value = 'ONLINE_EXAM'>ONLINE EXAM</option>
                      <option value = 'SCHEDULE_EXAM'>SCHEDULE EXAM</option>
                  </select>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Language</label>
                <div class="mb-3">
                  <select class="form-control" id= "target_lncode" name = "target_lncode">
                      <option value = 'LN01'>TAMIL</option>
                      <option value = 'LN02'>ENGLISH</option>
                  </select>
                </div>
               
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Question Order (Starting Number)</label>
                <div class="mb-3">
                  <input type = "text" class="form-control" id= "start_no" name = "start_no" />
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Exam Category</label>
                <div class="mb-3">
                  <select class="form-control" id= "cat_code" name = "cat_code">
                      <option value = ''>-----Select Category-----</option>
                       @foreach($category as $cat)
                          <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                       @endforeach
                  </select>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Exam Sub Category</label>
                <div class="mb-3">
                    <select class="form-control" id= "ex_code" name = "ex_code">
                        <option value = ''>-----Select Sub Category-----</option>
                        @foreach($subCategory as $sub)
                          <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <label>Target Exam Code</label>
                <div class="mb-3">
                  <select class="form-control" id= "exam_code" name = "exam_code">
                      
                  </select>
                </div>
            </div>
        </div>
    </div>
    </div>
      
    <hr>

    <div class="card mb-4">
    <div class="card-body px-4 pt-2 pb-2">

      <div class="row">
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>Year</label>
              <div class="mb-3">
                <select class="form-control" id= "bank_year" name = "bank_year">
                    <option value = ''>-----Select-----</option>
                    @for($i = 2017; $i <= 2040; $i++)
                      <option value = '{{$i}}'>{{$i}}</option>
                    @endfor
                </select>
              </div>
          </div>
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>Month</label>
              <div class="mb-3">
                <select class="form-control" id= "bank_month" name = "bank_month">
                    <option value = ''>-----Select-----</option>
                    @for($i = 1; $i <= 12; $i++)
                      <option value = '{{$i}}'>{{date("F", strtotime("$i/12/10"))}}</option>
                    @endfor
                </select>
              </div>
          </div>
      </div>
      <div class="row">
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>Language</label>
              <div class="mb-3">
                <select class="form-control" id= "ln_code" name = "ln_code">
                    <option value = 'LN01'>TAMIL</option>
                    <option value = 'LN02'>ENGLISH</option>
                </select>
              </div>
          </div>
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>Subject</label>
              <div class="mb-3">
                <select class="form-control" id= "subject_code" name = "subject_code">
                    <option value = ''>-----Select-----</option>
                    @foreach($subDetail as $cat)
                      <option value = '{{$cat->subject_code}}'>{{$cat->subject_name}}</option>
                    @endforeach
                </select>
              </div>
          </div>
      </div>

      <div class="row">
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>Question Bank Code</label>
              <div class="mb-3">
                <select class="form-control" id= "bank_code" name = "bank_code">
                    <option value = ''>-----Select-----</option>
                </select>
              </div>
          </div>
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>From Question Code</label>
              <div class="mb-3">
                <input type = "text" class="form-control" id= "from_no" name = "from_no" />
              </div>
          </div>
          <div class="col-12 col-sm-12 col-md-4 col-lg-4">
              <label>To Question Code</label>
              <div class="mb-3">
                <input type = "text" class="form-control" id= "to_no" name = "to_no" />
              </div>
          </div>

      </div>
    </div>
    </div>

    <hr>
    <div class="card mb-4">
    <div class="card-body px-4 pt-2 pb-2">
      <div class="row">
          <div class="col-6">
               <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
          </div>
      </div>
    </div>
   </div>
</form>
</div>
</div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>

<script>
$(document).ready(function() 
{
  $("#start_no, #from_no, #to_no").keydown(function (e) {
      numbersOnly(e);
  });

  $(document).on('change', '#tar_cat', function(e){
      e.preventDefault();
      var trCode = $('#tar_cat').val();
     
      if(trCode == "-"){
        $('#ex_code').html("<option value='' selected>---Select Target Category---</option>");
        return false;
      }

      $.ajax({
        url:"{{url('qbank/prod/get-target-categories')}}",
          type: 'GET',
          data:{'tar_cat':trCode},
          success: function( data ){
             $('#cat_code').empty();
             $('#cat_code').html(data);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $(document).on('change', '#cat_code', function(e){
      e.preventDefault();
      var ctCode = $('#cat_code').val();
      var trCode = $('#tar_cat').val();
      
      if(ctCode == "-"){
        $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
        return false;
      }

      if(trCode == "-"){
        $('#ex_code').html("<option value='' selected>---Select Target Category---</option>");
        return false;
      }

      $.ajax({
        url:"{{url('qbank/prod/get-exam')}}",
          type: 'GET',
          data:{'cat_code':ctCode, 'tar_cat':trCode},
          success: function( data ){
             $('#ex_code').empty();
             $('#ex_code').html(data);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $(document).on('change', '#ex_code', function(e){
      var exCode   = $(this).val();
      var ctCode   = $('#cat_code').val();
      var examType = $('#exam_pattern').val();
      var trCode   = $('#tar_cat').val();

      if(ctCode == "-"){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Category!'});
        return false;
      }

      if(exCode == "-"){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Sub Category!'});
        return false;
      }

      if(examType == "-"){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Exam Type!'});
        return false;
      }

      if(trCode == "-"){
        $('#ex_code').html("<option value='' selected>---Select Target Category---</option>");
        return false;
      }

      jQuery.ajax({
        url:"{{url('qbank/prod/get-codes')}}",
          type: 'GET',
          data:{'cat_code':ctCode, 'ex_code':exCode, 'ex_type':examType, 'tar_cat':trCode},
         
          success: function( data ){
             $('#exam_code').empty();
             $('#exam_code').html(data);
             
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $(document).on('change', '#subject_code', function(e){
      var sbCode  = $(this).val();
      var bkYear  = $('option:selected', '#bank_year').val();
      var bkMonth = $('option:selected', '#bank_month').val();
      var lnCode  = $('option:selected', '#ln_code').val();

      $('#bank_code').html("<option value='' selected>---Select Codes---</option>");

      if(bkYear == ''){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Year!'});
        return false;
      }

      if(bkMonth == ''){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Month!'});
        return false;
      }

      if(sbCode == ''){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Subject!'});
        return false;
      }

      if(lnCode == ''){
        iziToast.error({ title: 'Error!', position: 'center', message: 'Please Select Language!'});
        return false;
      }


      jQuery.ajax({
         url:"{{ url('/qbank/question/get-codes') }}",
          type: 'GET',
          data:{'subject_code':sbCode, 'bank_year':bkYear, 'bank_month':bkMonth, 'ln_code':lnCode},
         
          success: function( data ){
             $('#bank_code').empty();
             $('#bank_code').html(data);
             //console.log(data);
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $("#sh_form").validate({
      rules: {   
        cat_code  : "required",
        ex_code   : "required",
        exam_code : "required",
        bank_code : "required",                 
        from_no   : "required",
        to_no     : "required",
        start_no  : "required"
      },                    
      messages: {
        cat_code  : "Category Code is Empty",
        ex_code   : "Sub Category Code is Empty",
        exam_code : "Exam Code is Empty",
        bank_code : "From Question Bank Code is Empty",                 
        from_no   : "From Number is Empty",
        to_no     : "To Number is Empty",
        start_no  : "Starting No is Empty"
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

  function numbersOnly(e)
  {
    if ($.inArray(e.keyCode, [46, 8, 9, 27, 13, 110, 190, 32]) !== -1 ||
      (e.keyCode == 65 && ( e.ctrlKey === true || e.metaKey === true ) ) || 
      (e.keyCode >= 35 && e.keyCode <= 40)) {
        // let it happen, don't do anything
        return;
    }
    // Ensure that it is a number and stop the keypress
    if ((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105)) {
      e.preventDefault();
    }
  }

}); 
</script>
@stop