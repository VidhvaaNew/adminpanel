@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Subjects</h6>
</nav>
@stop

@section('content')

   <div class="container-fluid py-4">
      <!-- Your coding -->

      <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                       <div class="col-6 d-flex align-items-center">
                           <h6 class="mb-0">Sujects Add</h6>
                        </div>
                              <div class="col-6 text-end">
                                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/subjects')}}">View</a>
                             </div>
                       </div>
      </div>
      
      <div class="card-body px-4 pt-2 pb-2">
            
                   <form role="form" id = "sh_form"  method = "POST" action = "{{url('school-v2/subjects/store')}}" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="TUlsKrU5SARcBTd2FtUpvWqRCHbVhL2NM6V4ysVa" />
                    <div class="row">
                   
            
             <div class="col-3">
                      <label>Subject Name</label>
                         <div class="mb-3">
                         <input class=" form-control"  type="text"  name="sb_name" placeholder="Enter Subject Name" required>
                        </div>
                  </div>
                  <div class="col-3">
                  <label>Subject Name Tamil</label>
                         <div class="mb-3">
                             <input type="text" class="form-control"   name="sb_name_tamil" placeholder="Enter Subject Name" required> 
                        </div>
                  </div> </div>
                  <div class="row">
                  <div class="col-3">
                  <label>Subject Name g2</label>
                         <div class="mb-3">
                             <textarea class="form-control" placeholder="Enter ..."  name="sb_name_g2" ></textarea>
                        </div>
                  </div>
                  <div class="col-3">
                  <label>Subject Name g2 Tamil</label>
                         <div class="mb-3">
                         <textarea class="form-control" placeholder="Enter ..."  name="sb_name_g2_tamil" ></textarea>
                        </div>
                  </div></div>
                  <div class="row">
                  <div class="col-3">
                  <label>Subject Name g1 </label>
                         <div class="mb-3">
                         <textarea  class="form-control" placeholder="Enter ..."  name="sb_name_g1" > </textarea>
                        </div>
                  </div>
                  <div class="col-3">
                  <label>Subject Name g1 Tamil</label>
                         <div class="mb-3">
                         <textarea  class="form-control" placeholder="Enter ..."  name="sb_name_g1_tamil" > </textarea>
                        </div>
                  </div></div>
                  <div class="row">
                  <div class="col-3">
                      <label>Subject Type</label>
                         <div class="mb-3">
                         <select  class="form-control"  name="sb_type">
                             <option value="" selected disabled> Select Type</option>
                             <option value="gs">General Studies</option>
                             <option value="la">Language Studies</option>
                             <option value="bk">Book Back Questions</option>
                         </select>
                        </div>
                  </div> 
                  <div class="col-3">
                      <label>Subject Order</label>
                         <div class="mb-3">
                         <select  class="form-control"  name="sb_order" required >
                             <option value="" selected disabled> Select Order</option>
                                 <?php for( $i=1; $i<=25; $i++ ){ ?>
                                     <option value="{{$i}}">{{$i}}</option> 
                                 <?php } ?>
                        </select>
                       
                  </div>
             </div>
                 </div>
                 
                  <div class="col-3">
                      <label>Status</label>
                         <div class="mb-3">
                         <select  class="form-control"  name="sb_status"  >
                             <option value="" selected disabled> Select Status</option>
                             <option value="1">Active</option>
                             <option value="0">In Active</option>
                         </select>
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
      <!-- EndCoding-->
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 
  <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.4.1/jquery.js"></script>
    <script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/jquery-ui.min.js"></script>
    <link rel="stylesheet" type="text/css" media="screen" href="http://ajax.googleapis.com/ajax/libs/jqueryui/1.7.2/themes/base/jquery-ui.css">
    <script type="text/javascript">
$(document).ready(function() {
    $(".datepickeryear").datepicker({
     changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'yy',
        onClose: function(dateText, inst) { 
            //var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
            $(this).datepicker('setDate', new Date(inst.selectedYear, inst.selectedMonth, 1));
           
        }
});
$('.date-picker').datepicker( {
        changeMonth: true,
        changeYear: true,
        showButtonPanel: true,
        dateFormat: 'mm',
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
    message: 'added successfully..!',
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
    message: 'Already Updated ....',
});

});
</script>
@endif
@stop
@section('scripts')
@stop