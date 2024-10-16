@extends('layouts.aspirant')


@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Log Details</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-4" style="padding:20px;>
      <!-- Your coding -->

      <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                       <div class="col-6 d-flex align-items-center">
                           <h6 class="mb-0">Userwise Log Details</h6>
                        </div>
                              
                       </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
                   
      </div>
  </div>
  </div>

   <!-- EndCoding-->
  <div class="card shadow mb-4">
  <form role="form" id = "adminform" method = "POST" action = "{{url('aspirant/logdetails/adminwise/viewuser')}}" onsubmit="return checkform();">
        <div class="card-body">
              
                <div class="row height d-flex justify-content-center align-items-center">
                   <div class="col-3">
                       <label style="font-size:18px;font-family:Times New Romen;">Mobile No</label>
                             <div class="mb-3 search">
                          <i class="fa fa-search"></i>
                             <input type="text"  name="mobileno" class="form-control" pattern="[1-9]{1}[0-9]{9}" title="Enter 10 digit mobile number" placeholder="Enter mobile no" id="phone_number"  required><span id="validation_status"></span>
                    </div>
                </div>
                <div class="col-3">
                        <label style="font-size:18px;font-family:Times New Romen;">Date :</label>
                             <div class="mb-3 search">
                               <!--<i class="fa fa-search"></i>-->
                                <input type="date"  name="fromdate" class="form-control" id = "fromdate" placeholder="YYYY-MM-DD"  pattern="\d{4}-\d{2}-\d{2}"  required>
                           </div>
                    </div>
                
        </div>
    <br> <center><!-- <button type="submit" value="normal" class="btn btn-primary" name="view">Search</button>-->
                <button type="submit" style="background-color:hotpink;" value="top" name="view" class="btn btn-danger">Search</button>
               <button type="reset" class="btn btn-info">Reset</button></center>
     </form>
   </div>      
    </div>
    </div>
  </div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.1/jquery.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" type="text/css" media="screen" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/themes/base/jquery-ui.css">
    <script type="text/javascript">
        
$(document).ready(function() {
     function checkform()
      {
        var fdate=document.getElementById("fromdate").value;
        var date1 = new Date(fdate);
        
    document.getElementById("adminform").reset();
      }


    $(".fromdate").datepicker({
     changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        format: 'mm/dd/yyyy',
        onClose: function(dateText, inst) { 
            //var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            selectedDate = $.datepicker.formatDate("yy-mm-dd", $(this).datepicker('getDate'));
           
        }
});
$('.todate').datepicker( {
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        format: 'mm/dd/yyyy',
        onClose: function(dateText, inst) { 
            var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
            $(this).datepicker('setDate', new Date(year, month, 1));
        }
    });
    });
    </script>
  @if (session('alert'))
<script>
$(document).ready(function() {

    iziToast.success({
    title: 'OK',
    position: 'center',
    message: 'Data Moved successfully..!',
});

});
</script>
@endif
@if (session('alertdangers'))
<script>
$(document).ready(function() {

    iziToast.warning({
    title: 'Sorry',
    position: 'center',
    message: 'Sorry no data....',
});

});
</script>
@endif
@if (session('alertdanger'))
<script>
$(document).ready(function() {

    iziToast.warning({
    title: 'Sorry',
    position: 'center',
    message: 'Sorry already data moved....',
});

});
</script>
@endif
@stop
@section('scripts')
@stop