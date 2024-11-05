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
                  <h6 class="mb-0">Chapter with PDF Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school-v2/material/general/chapter/view/one')}}">View</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
                </div>
              </div>

              <?php 
                $transId = $chapters->trans_id;
                $gnCode  = $chapters->gn_code;
                $chCode  = $chapters->ch_code;
                $chName  = $chapters->ch_name;
                $chOrder = $chapters->ch_order;
                $dnStatus = $chapters->pdf_download_status;
                $lkStatus = $chapters->lock_status;
                $status   = $chapters->gs_status;
              ?>


              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> <b>Chapter Code </b>: {{$chCode}}</label> <br>
                  <label style="font-size: 18px;"> <b>Chapter Name</b> : {{$chName}} </label> <br>
                </div>
                <div class="col-6 text-end">
                </div>
              </div>
            </div>
            
            <div class="card-body px-4 pt-2 pb-2">


              <form role="form" id = "gn_form" method = "POST" action = "{{url('school-v2/material/general/chapter/update')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token"  value="{{ csrf_token() }}" />
                <input type="hidden" name="trans_id" id = "trans_id" value="{{ $transId }}" />
                <input type="hidden" name="gn_code"  id = "gn_code" value="{{ $gnCode }}" />
                <input type="hidden" name="ch_code"  id = "ch_code" value="{{ $chCode }}" />

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Chapter Order </span></label>
                        <div class="mb-3">
                          <select class="form-control" id= "ch_order" name = "ch_order">
                            @for($i = 1; $i <= 80; $i++)
                              @if($chOrder == $i)
                                <option value = '{{$i}}' selected>{{$i}}</option>
                              @else
                                <option value = '{{$i}}'>{{$i}}</option>
                              @endif
                            @endfor
                          </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-8">
                        <label>Pdf URL <span style="color:#DC7633"> (Leave it Blank If you are uploading PDF)</span></label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "pdf_url" name = "pdf_url">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-8">
                        <label>Upload PDF <span style="color:#DC7633">(Leave it Blank If you are entering PDF URL)</span></label>
                        <div class="mb-3">
                          <input type="file" class="form-control form-control-user" id="new_image" name="new_image">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>PDF Download Status <span style="color:#DC7633">(Default- Restrict) </span></label>
                        <div class="mb-3">
                          <select class="form-control" id= "dn_status" name = "dn_status">
                              @if($dnStatus == '0')
                                <option value = '0' selected>Restrict</option>
                              @else
                                <option value = '0'>Restrict</option>
                              @endif
                              @if($dnStatus == '1')
                                <option value = '1' selected>Allow</option>
                              @else
                                <option value = '1'>Allow</option>
                              @endif
                          </select>
                        </div>
                    </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>PDF Lock Status <span style="color:#DC7633">(Default- Open After Subscribe)</span> </label>
                        <div class="mb-3">
                          <select class="form-control" id= "lk_status" name = "lk_status">
                              @if($lkStatus == '1')
                                <option value = '1' selected>Open</option>
                              @else
                                <option value = '1'>Open</option>
                              @endif
                              @if($lkStatus == '0')
                                <option value = '0' selected>Lock</option>
                              @else
                                <option value = '0'>Lock</option>
                              @endif
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-8">
                        <label>Password</label>
                        <div class="mb-3">
                          <input type = "password" class="form-control" id= "pdf_password" name = "pdf_password" >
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
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."'});
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{
  
  $("#gn_form").validate({
          rules: {                      
              trans_id     : "required",
              pdf_password : "required"
          },                    
          messages: {
              trans_id     : "Transaction Id is Empty",
              pdf_password : "Password is Empty"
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
                id: 'General Chapter Edit',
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