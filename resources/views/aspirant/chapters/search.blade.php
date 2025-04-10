@extends('layouts.aspirant')justify-content-center


@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Chapters</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-4" style="padding:20px;">
      <!-- Your coding -->

      <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                       <div class="col-6 d-flex align-items-center">
                           <h6 class="mb-0">Chapters Search</h6>
                        </div>
                        <div class="col-6 text-end">
                               <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/chapters/Add')}}">ADD</a>
                               
                               <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/chapters')}}">View</a>
                             </div>
                       </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
                   
      </div>
  </div>
  </div>

   <!-- EndCoding-->
  <div class="card shadow mb-4">
  <form role="form" id = "adminform" method = "POST" action = "{{url('aspirant/chapters/search/viewchapters')}}" >
        <div class="card-body">
               <div class="row height d-flex justify-content-center align-items-center">
                   <div class="col-3">
                        <label style="font-size:18px;font-family:Times New Romen;">Categorey Name</label>
                             <div class="mb-3 search">
                             <select  class="form-control" name="ct_code"  required    id="catcode">
                           <option value="" selected disabled> Select cateogry name</option>
                           @foreach($categories as $code)
                            <option value="{{$code->ct_code}}"> {{$code->ct_name }}</option>
                        @endforeach
                           </select>
                           </div>
                    </div>
                <div class="row height d-flex justify-content-center align-items-center">
                   <div class="col-3">
                       <label style="font-size:18px;font-family:Times New Romen;">Exam Name</label>
                             <div class="mb-3 search">
                             <select  class="form-control" name="ex_code" id="examcode"  required >
                           
                           </select>
                    </div>
                </div>
                <div class="row height d-flex justify-content-center align-items-center">
                   <div class="col-3">
                       <label style="font-size:18px;font-family:Times New Romen;">Subject Name</label>
                             <div class="mb-3 search">
                             <select  class="form-control" name="sb_code"  required >
                         <option value="" selected disabled> Select subject</option>
                           @foreach($subject as $subject)
                            <option value="{{$subject->sb_code}}"> {{$subject->sb_name}}</option>
                        @endforeach
                        </select>
                            </div>
                 </div>
            </div>
        </div>
    <br> <center><br>
                <button type="submit" style="background-color:hotpink;" value="top" name="view" class="btn btn-danger">Search</button>
               <button type="reset" class="btn btn-info">Reset</button></center>
     </form>
   </div>      
    </div>
    </div>
  </div>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
    $(document).ready(function() {

$('#catcode').on('change', function () {
   
            var catcode = this.value;
            $("#examcode").html('');
            jQuery.ajax({
            url:"{{url('aspirant/get-exam')}}",
              type: 'GET',
              data:{'cat_code':catcode},
             
              success: function( data ){
                 $('#examcode').empty();
                 $('#examcode').html(data);
                 
              },
              error: function (xhr, b, c) {
                  console.log("xhr=" + xhr + " b=" + b + " c=" + c);
              }
          });

            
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