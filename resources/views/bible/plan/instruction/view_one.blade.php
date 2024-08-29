@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus </a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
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
                  <h6 class="mb-0">View Instruction</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/instr/add')}}">Add Instruction</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id= "inst_form" method = "GET" action = "{{url('bible/plan/instr/view/two')}}">
                
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Plan Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($planDetails as $cat)
                                <option value = '{{$cat->plan_code}}'>{{$cat->plan_code}} - {{$cat->plan_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Language Code </label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                              <option value = "LN01">Tamil</option>
                              <option value = "LN02">English</option>
                              <option value = "LN03">Malayalam</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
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
  

  $("#inst_form").validate({
        rules: {                      
            plan_code : "required",
            ln_code   : "required",
            ex_type   : "required",
        },                    
        messages: {
            plan_code : "Plan Code is Required",
            ln_code   : "Language Code is Required",
            ex_type   : "Exam Type is Required",
            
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
                id: 'exam',
                zindex: 999,
                title: 'View Instruction',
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