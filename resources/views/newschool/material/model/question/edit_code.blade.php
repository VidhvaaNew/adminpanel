@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Material Model</h6>
</nav>
@stop
@section('content')

<?php 
    
    $catCode  = $scheduleExams->ex_type;
    $exCode   = $scheduleExams->ex_code;
    $mmOrder  = $scheduleExams->mm_order;
    $mmStatus = $scheduleExams->mm_status;

?>
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Material Model Code Add</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/model/code/view')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "sh_form" method = "POST" action = "{{url('school-v2/material/model/code/update')}}">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}" />
                <input type="hidden" name="exam_code" id = "exam_code" value="{{ $scheduleCode }}" />
                <div class="row">
                    <div class="col-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($category as $cat)
                                @if($cat->ct_code == $catCode)
                                  <option value = '{{$cat->ct_code}}' selected>{{$cat->ct_name}}</option>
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
                                @if($sub->ex_code == $exCode)
                                  <option value = '{{$sub->ex_code}}' selected>{{$sub->ex_name}}</option>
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
                        <label>Order </label>
                        <div class="mb-3">
                          <select class="form-control" id= "mm_order" name = "mm_order">
                              <?php 
                                    for($i = 1; $i < 10; $i++){
                                        if($mmOrder == "MM0".$i)
                                          echo "<option value = 'MM0".$i."' selected>".$i."</option>";
                                        else
                                          echo "<option value = 'MM0".$i."' >".$i."</option>";
                                    }
                              ?>
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Status </label>
                        <div class="mb-3">
                          <select class="form-control" id= "mm_status" name = "mm_status">
                              <?php 
                                  if($mmStatus == "1") {
                                    echo "<option value = '1' selected>ACTIVE</option>";
                                  }
                                  else {
                                    echo "<option value = '1'>ACTIVE</option>";
                                  }

                                  if($mmStatus == "2") {
                                    echo "<option value = '2' selected>INACTIVE</option>";
                                  }
                                  else {
                                    echo "<option value = '2'>INACTIVE</option>";
                                  }
                              ?>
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
<?php
    if(session()->has('Result'))
    {
        $result  = session('Result');
        $status  = $result['Status'];
        $message = $result['Message'];
        if($status)
        {
            echo "<script>
            $(document).ready(function()  {
                iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff', messageColor: '#ffffff', message: '".$message."'});
            });
            </script>";
        }
        else 
        {
            echo "<script>
            $(document).ready(function()  {
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."' });
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{
  
  $("#sh_form").validate({
          rules: {                      
              cat_code  : "required",
              ex_code   : "required",
              exam_code : "required",
              mm_order  : "required",
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              exam_code : "Exam Code is Empty",
              mm_order  : "Material Model Order is Empty",
              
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