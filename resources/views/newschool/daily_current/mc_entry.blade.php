@extends('layouts.school_new')
@section('styles')
<style type = "text/css">
    table, th, td {font-size:13px;}
    l-title {margin-bottom:2px !important;margin-left:5px !important;font-sze:12px;color:black !important;}
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
</ol>
<h6 class="font-weight-bolder mb-0">Monthly Current Affairs</h6>
</nav>
@stop
@section('content')

<!-- Your code here-->
<div class="card mb-4">
<div class="card-header pb-0">
    <div class="row">
        <div class="col-6 d-flex align-items-center">
          <h6 class="mb-0">Current Affairs Entry</h6>
        </div>
        <div class="col-6 text-end">
          <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/monthly/current/view/one')}}">View</a>
          <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
        </div>
    </div>
    <br>
</div>

<div class="card-body px-4 pt-2 pb-2">
<!-- Add your data --> 
    <form id="id_mca_form" class="user" action="{{url('school-v2/monthly/current/store')}}" method="post" enctype="multipart/form-data">
        <input type="hidden" name="_token"   value="{{ csrf_token() }}">

        <div class="form-group row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-sm-0">
                <label for = "ca_year" class="l-title">Year</label>
                <input type = "text" class="form-control" id="ca_year" name="ca_year" placeholder="YYYY" />
            </div>
        </div>

        <div class="form-group row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-sm-0">
                <label for = "ca_month" class="l-title">Month</label>
                <input type = "text" class="form-control" id="ca_month" name="ca_month" placeholder="MM" />
            </div>
        </div>

        <div class="form-group row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-sm-0">
                <label for = "ln_code" class="l-title">Language</label>
                <select class="form-control " id="ln_code" name="ln_code" >
                   <option value = "LN01">Tamil</option>
                   <option value = "LN02">ENGLISH</option>
                </select>
            </div>
        </div>

        <div class="form-group row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-sm-0">
                <label for = "pdf_content" class="l-title">Pdf Content</label>
                <input type="file" class="form-control " id="pdf_content" name="pdf_content" >
            </div>
        </div>

        <hr>

        <div class="form-group row">
            <div class="col-12 col-sm-12 col-md-6 col-lg-6 mb-3 mb-sm-0">
                <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_submit">Add Current Affair</a>
            </div>
        </div>
                
    </form>
    <!-- End Form -->
            
</div>
</div>
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" 
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
    $('#ca_year').datetimepicker({
        format: 'YYYY'
    });

    $('#ca_month').datetimepicker({
        format: 'MMMM'
    });

    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        var z =[];
        z = checkData();

        if(z[0] != 0){
            iziToast.error({ title: 'Error!', position: 'center', message: z[1]});
            return false;
        }
        
        iziToast.question({
            timeout: 20000, close: false, overlay: true,
            displayMode: 'once', id: 'question', zindex: 999,
            title: 'Monthly Current Affairs', message: 'Are you sure?', position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
         
                    $('#id_mca_form').submit();
         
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
    });
        
    function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
        
        if($("#ca_date").val() == "") {
            z[0] = 1;
            z[1] = "Please Select Date";
        }
        if($("#ca_month").val() == "") {
            z[0] = 1;
            z[1] = "Please Select Month";
        }
        if($('option:selected', "#ln_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Language";
        }
        
        return z;
    }
});
</script>
@stop
@stop