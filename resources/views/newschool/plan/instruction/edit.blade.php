@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Exam Instruction Details</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Edit Instruction</h6>
                </div>
                
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/school-v2/plan/instr/view/two?cat_code=".$ctCode."&ex_code=".$exCode."&ex_type=".$exType; ?>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/instr/add')}}">Add New Instruction</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Category : {{$ctName}} </label> <br>
                  <label style="font-size: 18px;"> Sub Category : {{$exName}} </label> <br>
                  <label style="font-size: 18px;"> Exam Type : {{$typeName}} </label> 
                </div>
                <div class="col-6 text-end">
                  
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id= "inst_form" method = "POST" action = "{{url('school-v2/plan/instr/update')}}">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">
                <input type = "hidden" id = "ct_code" name = "ct_code" value = "{{$ctCode}}" />
                <input type = "hidden" id = "ex_code" name = "ex_code" value = "{{$exCode}}" />
                <input type = "hidden" id = "ex_type" name = "ex_type" value = "{{$exType}}" />
                <input type = "hidden" id = "in_id"   name = "in_id"   value = "{{$insId}}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <label>Instruction</label>
                        <div class="mb-3">
                          <textarea class="form-control" id="ins_detail" name="ins_detail" placeholder="" rows="2" style = "font-size:16px;">
                              {{$instructions->instructions}}
                          </textarea>
                        </div>
                    </div>
                </div>
               
                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" id = "btn_submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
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
  CKEDITOR.replace( 'ins_detail', {
       height:"400px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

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
                title: 'Edit Instruction ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        $('#inst_form').submit();
             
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
      
        if(CKEDITOR.instances['ins_detail'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Instructions";
        }
        
        return z;
    }
}); 
</script>
@stop