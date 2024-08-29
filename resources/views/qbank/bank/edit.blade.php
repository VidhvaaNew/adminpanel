@extends('layouts.qbank')
@section('styles')  
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Bank Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Add New Question Bank Code</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('qbank/bank/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "POST" action = "{{url('qbank/bank/update')}}">
                <input type="hidden" name="_token"    value="{{ csrf_token() }}" />
                <input type="hidden" name="bank_code" value="{{ base64_encode($bkCode) }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Title</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "bank_title" name = "bank_title" value = "{{$bkDetail->bank_title}}"/>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Year</label>
                        <div class="mb-3">
                          <select class="form-control" id= "bank_year" name = "bank_year">
                              <option value = ''>-----Select-----</option>
                              @for($i = 2017; $i <= 2040; $i++)
                                @if($i == $bkDetail->bank_year)
                                    <option value = '{{$i}}' selected>{{$i}}</option>
                                @else
                                    <option value = '{{$i}}'>{{$i}}</option>
                                @endif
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
                                @if($i == $bkDetail->bank_month)
                                    <option value = '{{$i}}' selected>{{date("F", strtotime("$i/12/10"))}}</option>
                                @else
                                    <option value = '{{$i}}'>{{date("F", strtotime("$i/12/10"))}}</option>
                                @endif
                              @endfor
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Subject</label>
                        <div class="mb-3">
                          <select class="form-control" id= "subject_code" name = "subject_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($subDetail as $cat)
                                @if($cat->subject_code == $bkDetail->subject_code)
                                    <option value = '{{$cat->subject_code}}' selected>{{$cat->subject_name}}</option>
                                @else
                                    <option value = '{{$cat->subject_code}}'>{{$cat->subject_name}}</option>
                                @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                                @if($bkDetail->ln_code == "LN01")
                                    <option value = 'LN01' selected>TAMIL</option>
                                @else
                                    <option value = 'LN01'>TAMIL</option>
                                @endif
                                @if($bkDetail->ln_code == "LN02")
                                    <option value = 'LN02' selected>ENGLISH</option>
                                @else
                                    <option value = 'LN02'>ENGLISH</option>
                                @endif
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-8 col-lg-8">
                        <label>Chapters</label>
                        <div class="mb-3">
                          <select class="form-control " multiple  id= "chapters" name = "chapters[]">
                            <?php 
                            $ch2 = explode("-", $bkDetail->ch_code);

                            if(!empty($chDetail))
                            {
                                foreach($chDetail as $cat)
                                {
                                    $flag = false;
                                    if(sizeof($ch2) > 0){
                                        foreach($ch2 as $ch){
                                          if($ch == $cat->chapter_code){
                                            $flag = true;
                                          }
                                        }
                                      }

                                    if($flag){
                                        echo "<option value = '{{$cat->chapter_code}}' selected> {{$cat->chapter_code}} - {{$cat->chapter_name}}</option>";
                                    }
                                    else {
                                        echo "<option value = '{{$cat->chapter_code}}'> {{$cat->chapter_code}} - {{$cat->chapter_name}}</option>";
                                    }
                                }
                            }
                                
                            ?>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Comment</label>
                        <div class="mb-3">
                          <textarea class="form-control" id= "bank_comment" name = "bank_comment" rows=5>{{$bkDetail->bank_comment}}</textarea>  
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
<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<!-- (Optional) Latest compiled and minified JavaScript translation files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/i18n/defaults-*.min.js"></script>
<?php
if(session()->has('Result'))
{
    $result  = session('Result');
    $status  = $result['Status'];
    $message = $result['Message'];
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
    session()->forget('Result');
}
?>
<script>
$(document).ready(function() 
{
    $('#chapters').selectpicker();

    $(document).on('change', '#subject_code', function(e){
      var sbCode = $("#subject_code option:selected").val();

      if(sbCode == ""){
        return false;
      }

      jQuery.ajax({
        url:"{{url('qbank/get-chapters')}}",
          type: 'GET',
          data:{'subject_code':sbCode},
         
          success: function( data ){
             $('#chapters').selectpicker('destroy');
             $('#chapters').empty();
             $('#chapters').html(data);
             $('#chapters').selectpicker();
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
        bank_comment : "required"
      },                    
      messages: {
        bank_title   : "Bank Title is Empty",
        bank_year    : "Year is Empty",
        bank_month   : "Month is Empty",
        subject_code : "Subject is Empty",                 
        ln_code      : "Language is Empty",
        bank_comment : "Comment is Empty"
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