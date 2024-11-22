@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Enquired Users - Download</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id="paid_form" method = "POST" action = "{{url('aspirant/digital/mongo/enquiry/download/two')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Category</label>
                        <div class="mb-3">
                          <select class="form-control" id= "page_type" name = "page_type">
                              <option value = ''>-----Select Category-----</option>
                              @foreach($Enquiries as $cat)
                                <option value = '{{$cat->plan_code}}'>{{$cat->plan_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Enquiry Id</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "enquiry_id" name = "enquiry_id" />
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Staff Name</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "staff_name" name = "staff_name" />
                        </div>
                    </div>
                     <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Agent Id</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" id= "agent_id" name = "agent_id" />
                        </div>
                    </div>
                </div>

                <div class="row">
                   <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Number of Entries</label>
                        <div class="mb-3">
                          <input type = "number" class="form-control" id= "no_of_entries" name = "no_of_entries" />
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Password</label>
                        <div class="mb-3">
                          <input type = "password" class="form-control" id= "pass_word" name = "pass_word" />
                        </div>
                    </div>
                </div>
                


                
                
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">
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
  $(document).on('change', '#page_type', function(e){
      var campName = $(this).val();

      if(campName == '') {
        alert("Please Select Package..");
      }
    
      jQuery.ajax({
        url:"{{url('aspirant/digital/mongo/enquiry/last-data')}}",
          type: 'GET',
          data:{'comp_name':campName},
          success: function( data ){
             $('#enquiry_id').val(data)
          },
          error: function (xhr, b, c) {
              console.log("xhr=" + xhr + " b=" + b + " c=" + c);
          }
      });
  });

  $("#paid_form").validate({
          rules: {                      
              page_type  : "required",
              pass_word  : "required",
              staff_name : "required",
              enquiry_id : "required",
              agent_id   : "required",
              no_of_entries : "required"
          },                    
          messages: {
              page_type  : "Page Type is Empty",
              pass_word  : "Password is Empty",
              staff_name : "Staff Name is required",
              enquiry_id : "Enquiry Id is required",
              agent_id   : "Agent Id is required",
              no_of_entries : "Number of entries is required"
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