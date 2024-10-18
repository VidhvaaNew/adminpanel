@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Add New Question</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('qbank/question/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "GET" action = "{{url('qbank/question/entry/two')}}">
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
                        <label>Question Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "bank_code" name = "bank_code">
                              <option value = ''>-----Select-----</option>
                          </select>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>

<script>
$(document).ready(function() 
{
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
        bank_title   : "required",
        bank_year    : "required",
        bank_month   : "required",
        subject_code : "required",                 
        ln_code      : "required",
        bank_code    : "required"
      },                    
      messages: {
        bank_title   : "Bank Title is Empty",
        bank_year    : "Year is Empty",
        bank_month   : "Month is Empty",
        subject_code : "Subject is Empty",                 
        ln_code      : "Language is Empty",
        bank_code    : "Bank Code is Empty"
      },
      highlight: function(element) {
          $(element).closest('.form-group').addClass('has-error');
      },
      unhighlight: function(element) {
          $(element).closest('.form-group').removeClass('has-error');
      },
      submitHandler: function(form) {
          e.preventDefault();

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