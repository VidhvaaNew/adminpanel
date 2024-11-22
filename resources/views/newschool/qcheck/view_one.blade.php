@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Check</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Question Check</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('school-v2/question/check/two')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-4">
                        <label>Question keywords or question</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "ques_text" name = "ques_text">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Pattern Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "pat_type" name = "pat_type">
                              <option value = ''>-----Select Type-----</option>
                              <option value = 'Q'>Question</option>
                              <option value = 'A'>Answer</option>
                              
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label>Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ex_type" name = "ex_type">
                              <option value = ''>-----Select Type-----</option>
                              <option value = 'ONLINE'>online</option>
                              <option value = 'DAILY'>daily</option>
                              <option value = 'SCHEDULE'>schedule</option>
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
 
  $("#paid_form").validate({
          rules: {                      
              ques_text  : "required",
              ex_type   : "required",
              
          },                    
          messages: {
              ques_text  : "Category code is Empty",
              ex_type  : "Sub Category is Empty",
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