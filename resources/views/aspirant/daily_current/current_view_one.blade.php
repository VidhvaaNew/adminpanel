@extends('layouts.aspirant')
@section('styles')
    <style type = "text/css">
        table, th, td {font-size:13px;}
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Current Affairs</h6>
</nav>
@stop
@section('content')

    <!-- Your code here-->
    <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-6 d-flex align-items-center">
              <h6 class="mb-0">Current Affairs Details</h6>
            </div>
          
            <div class="col-6 text-end">
              <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('aspirant/daily/current/entry')}}">Add Current Affairs</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/material/dashboard')}}">Back</a>
            </div>
          </div>

          <br>

        </div>
        <div class="card-body px-4 pt-2 pb-2">
          <!-- Add your data --> 
               <form id="id_ca_form" class="user" action="{{url('aspirant/daily/current/view/two')}}" method="post" >
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">
                
               <div class="form-group row">
                  
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Language</label>
                    <select class="form-control " id="ln_code" name="ln_code" >
                       <option value = "LN01">Tamil</option>
                       <option value = "LN02">ENGLISH</option>
                    </select>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Date</label>
                    <input type="text" class="form-control form-control-user" id="cur_date" name="cur_date" placeholder="YYYY-MM-DD">
                  </div>


                </div>

                 <hr>
                <div class="form-group row" style = "margin-bottom:6px;">
                  <div class="col-sm-12 col-xl-4 col-md-4 mb-3 mb-sm-0">
                      <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_submit"> View Current Affair</a>
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                        <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_active"> Activate All</a>
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                       <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_inactive">In-Activate All</a>
                  </div>
                </div>


                
              </form>
           
           <!-- End Form -->
            
        </div>
        </div>
    </div>

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
    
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
            iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff', messageColor: '#ffffff', message: '".$message."', });
        });
        </script>";
    }
    else 
    {
        echo "<script>
        $(document).ready(function()  {
            iziToast.error({ title: 'Error!', position: 'center', message: '".$message."', });
        });
        </script>";
    }
    session()->forget('Result');
}
?>
<script>
 $(document).ready(function() 
  {
    $('#cur_date').datetimepicker({ format: 'YYYY-MM-DD' });
   
    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        var z =checkData();
        if(z[0] != 0){
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
            return false;
        }
        
        iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'CA', zindex: 999, title: 'Daily Current Affairs ',
            message: 'Are you sure?', position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
                    $('#id_ca_form').attr('action', "/aspirant/daily/current/view/two").submit();
                }, true],
                ['<button>NO</button>', function (instance, toast) {
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                }],
            ],
            onClosing: function(instance, toast, closedBy){ console.info('Closing | closedBy: ' + closedBy); },
            onClosed: function(instance, toast, closedBy){ console.info('Closed | closedBy: ' + closedBy); }
        });
        
    });

    $('#btn_active').on('click',function(e)
    {
        e.preventDefault();
        var z =checkData();
        if(z[0] != 0){
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
            return false;
        }
        
        iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'CA', zindex: 999, title: 'Daily Current Affairs ',
            message: 'Are you sure Active all CA?', position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
                    $('#id_ca_form').attr('action', "/aspirant/daily/current/active/all").submit();
                }, true],
                ['<button>NO</button>', function (instance, toast) {
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                }],
            ],
            onClosing: function(instance, toast, closedBy){ console.info('Closing | closedBy: ' + closedBy); },
            onClosed: function(instance, toast, closedBy){ console.info('Closed | closedBy: ' + closedBy); }
        });
    });

    $('#btn_inactive').on('click',function(e)
    {
        e.preventDefault();
        var z =checkData();
        if(z[0] != 0){
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
            return false;
        }
        
        iziToast.question({
            timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'CA', zindex: 999, title: 'Daily Current Affairs ',
            message: 'Are you sure Active all CA?', position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
                    $('#id_ca_form').attr('action', "/aspirant/daily/current/in-active/all").submit();
                }, true],
                ['<button>NO</button>', function (instance, toast) {
                    instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                }],
            ],
            onClosing: function(instance, toast, closedBy){ console.info('Closing | closedBy: ' + closedBy); },
            onClosed: function(instance, toast, closedBy){ console.info('Closed | closedBy: ' + closedBy); }
        });
    });
        
    function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
        
        if($("#cur_date").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Date";
        }
        
        if($('option:selected', "#ln_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Language";
        }

        if($('option:selected', "#cat_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Cateogry";
        }
        
        return z;
    }
 });
</script>
@stop
@stop