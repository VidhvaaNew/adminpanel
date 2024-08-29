@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan Details</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Advertisement Entry</h6>
                </div>
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/aspirant/plan/detail/ad/".$code; ?>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school-v2/plan/detail/view/one')}}">Plan View</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-5 col-lg-5">
                        <div class="table-responsive">
                            <table class="table table-striped align-items-center mb-0">
                                <tr><th>Plan Code </th><td>{{$planCode}}</td></tr>
                                <tr><th>Plan Name </th><td>{{$planName}}</td></tr>
                                <tr><th>Plan Amount </th><td>{{$planAmount}}</td></tr>
                            </table>
                        </div>
                    </div>
                </div>

              <form role="form" id = "exam_form" method = "POST" action = "{{url('school-v2/plan/ad/entry/store')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token"    value="{{ csrf_token() }}">
                <input type="hidden" name="plan_code" value="{{ $planCode }}"> 
                <input type="hidden" name="ln_code"   value="{{ $lnCode }}">   

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-8">
                        <label>Image  <span style="color:#DC7633"></span></label>
                        <div class="mb-3">
                          <div class="mb-3">
                            <input type="file" class="form-control " id="image_url" name="image_url" >
                          </div>
                        </div>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold" id="btn_submit">
                             @if($planAdStatus)
                                <b>Update</b>
                             @else
                                <b>Submit</b>
                             @endif
                         </button>
                    </div>
                </div>
                   
               
                <div class="row">
                    <div class="col-5">
                        <label for = "plan_detail">Payment Advertisement</label>
                        <div class="mb-3">
                           <?php
                                    if($planAdStatus){
                                        echo $planAd1;
                                    }
                              ?>
                        </div>
                    </div>
                    <div class="col-5">
                        <label for = "plan_image">Plan View Details Advertisement</label>
                        <div class="mb-3">
                            <?php
                                    if($planAdStatus){
                                        echo $planAd2;
                                    }
                            ?>
                         
                        </div>
                    </div>
                </div>

                
               
                
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="//cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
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
    

   $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        var z =[];
        z = checkData();
        
        if(z[0] == 0)
        {
            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Plan Advertisement ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        $('#exam_form').submit();
             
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
        else 
        {
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
        }
        
        
        
        
    });
   function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
      
        if($('#plan_detail').val() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Payment Advertisement";
        }
        
        if($('#plan_image').val() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter View Detail ";
        }
        
        return z;
    }

 
}); 
</script>
@stop