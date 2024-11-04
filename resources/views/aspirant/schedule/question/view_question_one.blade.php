@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
                  <h6 class="mb-0">Schedule Exam Question View</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/schedule/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "GET" action = "{{url('aspirant/schedule/question/view/two')}}">
               
                
                <div class="row">
                    <div class="col-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($category as $cat)
                                @if($role->role == "WFH")
                                    @if($cat->ct_code == "EXCT11")
                                        <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                                    @endif
                                @else
                                    <option value = '{{$cat->ct_code}}'>{{$cat->ct_name}}</option>
                                @endif
                                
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
                                @if($role->role == "WFH")
                                    @if($sub->ex_code == "BA02")
                                        <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                                    @endif
                                @else
                                    <option value = '{{$sub->ex_code}}'>{{$sub->ex_name}}</option>
                                @endif
                                
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Exam Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "exam_code" name = "exam_code">
                              <option value = ''>-----Select Exam Code-----</option>
                             
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                              <option value = 'LN01'>TAMIL</option>
                              <option value = 'LN02'>ENGLISH</option>
                          </select>
                        </div>
                    </div>
                </div>

                
                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                    <div class="col-6">
                         <button class="btn btn-outline-info text-info text-gradient font-weight-bold" id = "btn_print">Print View</button>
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
<!---------------------------------- THIS CDN IS  FOR SELECT2  ------------------------------------->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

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
  
  $(document).on('change', '#ex_code', function(e){
      var exCode = $(this).val();
      var ctCode = $('#cat_code').val();

      if(exCode != '-' && ctCode != '-')
      {
        jQuery.ajax({
             url:"{{ url('aspirant/schedule/question/getExamCodes') }}",
              type: 'GET',
              data:{'cat_code':ctCode, 'ex_code':exCode},
             
              success: function( data ){
                 $('#exam_code').empty();
                 $('#exam_code').html(data);
                 //console.log(data);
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
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              exam_code : "Exam Code is Empty",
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

      $('#btn_print').on('click',function()
      {
        

        if($("#cat_code").val() == ""){
            iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Exam Category is empty.."  });
            return false;
        }

        if($("#ex_code").val() == ""){
            iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Exam Sub Category is empty.."  });
            return false;
        }

        if($("#exam_code").val() == ""){
            iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Please Select Exam Code.."  });
            return false;
        }

        $('#sh_form').attr('action', "/aspirant/schedule/question/view/print").submit();


    });
      $('#exam_code').select2({
           placeholder: "Select Exam Code", // Placeholder text
           allowClear: true // Allow clearing the selection
       });
}); 
</script>
@stop