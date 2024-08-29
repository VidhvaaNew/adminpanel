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
                  <h6 class="mb-0">Add Instruction</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/instr/view/one')}}">View Instruction</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id= "inst_form" method = "POST" action = "{{url('school-v2/plan/instr/store')}}">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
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
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Sub Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_code" name = "ex_code">
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_type" name = "ex_type">
                              <option value = '-'>-----Select List-----</option>
                              @foreach($examLists as $cat)
                                <option value = '{{$cat->id}}'>{{$cat->exam_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                              <option value = ''>-----Select Language-----</option>
                              @foreach($language as $cat)
                                <option value = '{{$cat->id}}'>{{$cat->ln_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                        <label>Instruction</label>
                        <div class="mb-3">
                          <textarea class="form-control" id="ins_detail" name="ins_detail" placeholder="" rows="2" style = "font-size:16px;">
                              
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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

  $(document).on('change', '#cat_code', function(e){
      var ctCode = $(this).val();
        
      if(ctCode != '')
      {
          $.ajax({
              url: '<?php echo url("school-v2/get-exam");?>',
              type: 'GET',
              data: {'cat_code':ctCode},
              success: function(data){
                  $('#ex_code').html(data);
              },
              error: function (xhr, b, c) {
                  console.log('xhr=' + xhr + ' b=' + b + ' c=' + c);
              }
          });
      }
      else{
          $('#ex_code').html("<option value='' selected>---Select Sub Category---</option>");
      }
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
              title: 'Add Instruction ',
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

      if($('#cat_code').val() == "")
      {
          z[0] = 1;
          z[1] = "Please Select Category Code";
      }

      if($('#ex_code').val() == "")
      {
          z[0] = 1;
          z[1] = "Please Select Sub Category Code";
      }

      if($('#ex_type').val() == "")
      {
          z[0] = 1;
          z[1] = "Please Select Exam Type";
      }

      if($('#ln_code').val() == "")
      {
          z[0] = 1;
          z[1] = "Please Select Language";
      }
      
      return z;
  }
}); 
</script>
@stop