@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">General Studies</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Subject Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
                </div>
              </div>
            </div>

            <?php 
    
                $gnCode  = $subjectDetail->gn_code;
                $catCode = $subjectDetail->ct_code;
                $exCode  = $subjectDetail->ex_code;
                $lnCode  = $subjectDetail->ln_code;
                $sbCode  = $subjectDetail->sb_code;
                $sbName  = $subjectDetail->sb_name;
                $sbOrder = $subjectDetail->sb_order;
                $sbStatus  = $subjectDetail->sb_status;
            ?>

            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "gn_form" method = "POST" action = "{{url('school-v2/material/general/subject/update')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" name="gn_code" value="{{ $gnCode }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "cat_code" name = "cat_code">
                              <option value = '-'>-----Select Category-----</option>
                              @foreach($category as $cat)
                                  @if($catCode == $cat->ct_code)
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
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                            <option value = '-'>-----Select Sub Category-----</option>
                              @foreach($subCategory as $cat)
                                  @if($exCode == $cat->ex_code)
                                    <option value = '{{$cat->ex_code}}' selected>{{$cat->ex_name}}</option>
                                  @else
                                    <option value = '{{$cat->ex_code}}'>{{$cat->ex_name}}</option>
                                  @endif
                              @endforeach
                          </select>
                        </div>
                    </div>

                </div>
                <hr>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Language </label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                             <option value = '-'>-----Select Language-----</option>
                             @foreach($language as $cat)
                                @if($lnCode == $cat->ln_code)
                                    <option value = '{{$cat->ln_code}}' selected>{{$cat->ln_name}}</option>
                                  @else
                                    <option value = '{{$cat->ln_code}}' >{{$cat->ln_name}}</option>
                                  @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Subect </label>
                        <div class="mb-3">
                          <select class="form-control" id= "sb_code" name = "sb_code">
                              @foreach($subDetail as $cat)
                                  @if($sbCode == $cat->trans_id)
                                    <option value = '{{$cat->trans_id}}' selected>{{$cat->sb_name}}</option>
                                  @else
                                    <option value = '{{$cat->trans_id}}'>{{$cat->sb_name}}</option>
                                  @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Subject Order </label>
                        <div class="mb-3">
                          <select class="form-control" id= "sb_order" name = "sb_order">
                              @for($i = 1; $i <= 80; $i++)
                                 @if($sbOrder == $i)
                                    <option value = '{{$i}}' selected>{{$i}}</option>
                                  @else
                                    <option value = '{{$i}}'>{{$i}}</option>
                                  @endif
                              @endfor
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
            $(document).ready(function()  {
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."' });
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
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
      var ctCode = $(this).val();

      if(ctCode != '-')
      {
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
      }
      else{
          $('#ex_code').html("<option value='-' selected>---Select Exam---</option>");
          
      }
  });


  $(document).on('change', '#ln_code', function(e){
      
      if($(this).val() == "-") {
        return false;
      }

      jQuery.ajax({
        url:"{{url('school-v2/get-subject')}}",
          type: 'GET',
          data:{'ln_code':$(this).val()},
         
          success: function( data ){
             $('#sb_code').empty();
             $('#sb_code').html(data);
             
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  /*$(document).on('change', '#sb_code', function(e){
      
      if($(this).val() == "-") {
        return false;
      }

      jQuery.ajax({
        url:"{{url('school-v2/get-chapter')}}",
          type: 'GET',
          data:{'sb_code':$(this).val()},
         
          success: function( data ){
             $('#ch_code').empty();
             $('#ch_code').html(data);
             
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });*/

  $("#gn_form").validate({
          rules: {                      
              cat_code  : "required",
              ex_code   : "required",
              ln_code : "required",
              sb_code : "required",
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              ln_code   : "Language is Empty",
              sb_code   : "Subject is Empty",
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {

              iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'General Subject Entry',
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