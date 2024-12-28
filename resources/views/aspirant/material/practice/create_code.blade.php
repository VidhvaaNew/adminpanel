@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Practice Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Practice Exam Code Add</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/practice/code/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "POST" action = "{{url('aspirant/practice/code/store')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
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
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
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
                     <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "language_code" name = "language_code">
                              <option value = 'LN01'>TAMIL</option>
                              <option value = 'LN02'>ENGLISH</option>
                          </select>
                        </div>
                    </div>
                </div>

                
                <div class="row">
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Practice Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_category" name = "exam_category">
                                <option value = 'GENERAL'>GENERAL STUDIES</option>
                                <option value = 'LANGUAGE'>LANGUAGE STUDIES</option>
                                <option value = 'CURRENT'>CURRENT AFFAIRS</option>
                                <option value = 'UNIT'>UNIT MATERIAL</option>

                          </select>
                        </div>
                    </div>
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Subject </label>
                        <div class="mb-3">
                         <select class="form-control" id= "subject_code" name = "subject_code">
                              <option value = '-'>Selet Subject</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Chapter</label>
                        <div class="mb-3">
                          <select class="form-control" id= "chapter_code" name = "chapter_code">
                             <option value = '-'>Selet Chapter</option>
                          </select>
                        </div>
                    </div>
                    
                </div>

                 <div class="row">
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Enter Code </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_code" name = "exam_code">
                             
                          </select>
                        </div>
                    </div>
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Enter Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_name" name = "exam_name">
                        </div>
                    </div>
                    <div class="col-4 col-sm-12 col-md-4 col-lg-4">
                        <label>Enter Set Name </label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "exam_set" name = "exam_set">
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

    $(document).on('change', '#cat_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#cat_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
            url:"{{url('aspirant/get-exam')}}",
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
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Exam---</option>");
          
      }
  });

    $(document).on('change', '#exam_category', function(e){
      
      var ctCode = $('#cat_code').val();
      var exCode = $('#ex_code').val();
      var exCat  = $('#exam_category').val();
      var lnCode = $('option:selected', '#language_code').val();

      if(exCode != '-' && ctCode != '-' && exCat != '')
      {
        jQuery.ajax({
            url:"{{url('aspirant/practice/get-subjects')}}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode, 'exam_category':exCat, 'ln_code' :lnCode},
             
              success: function( data ){
                 $('#subject_code').empty();
                 $('#subject_code').html(data);
                 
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

  

  $("#sh_form").validate({
          rules: {                      
              cat_code  : "required",
              ex_code   : "required",
              exam_code : "required",
              exam_name : "required",
              exam_category : "required",
              exam_set : "required",
              subject_code : "required",
              chapter_code : "required",
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              exam_code : "Exam Code is Empty",
              exam_name : "Exam Name is Empty",
              exam_category : "Category is Empty",
              exam_set : "Set Name is Empty",
              subject_code : "Subject Code is Empty",
              chapter_code : "Chapter Code is Empty",
              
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