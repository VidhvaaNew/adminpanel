@extends('layouts.bible')
@section('styles')  
    <meta http-equiv="refresh" content="15" > 
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bible</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Material</h6>
</nav>
@stop
@section('content')

 <div class="container-fluid py-4" >
    
      <div class="row mt-4">
       
       
      </div>
      <div class="row" >
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4" >
          <div class="card" ><br>
            <a class="btn btn" style="background-color:#54332C;color:white;padding: 20px;" href ="{{url('bible/material/dailyquote/')}}">Daily Quotes / இன்றைய வசனம் <br> പ്രതിദിന ഉദ്ധരണികൾ</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4" >
          <div class="card" ><br>
             <a class="btn btn" style="background-color:#728080;color:white;padding: 20px;" href ="{{url('bible/material/dailysermon/')}}">Daily Sermon / மறையுரைகள் <br> മറയുരൈകൾ</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card"><br>
            <a class="btn btn" style="background-color:#2d3333;color:white;padding: 20px;" href ="{{url('bible/material/dailysaint/')}}">Daily Saint / இன்றைய புனிதர் <br> ഇന്നത്തെ വിശുദ്ധർ</a>
          </div>
        </div>

        <div class="col-xl-3 col-sm-6">
             <div class="card"><bR>
               <a class="btn btn-" style="background-color: #97805E ;color:white;padding: 20px;" href ="{{url('bible/material/dailygood/')}}">Daily Good News / இன்றைய நற்செய்தி <br> ഇന്നത്തെ നർപ്പതി</a>
           </div>
        </div>
       
      </div><br>
      <div class="row" >
          


        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
             <div class="card"><bR>
               <a class="btn btn-" style="background-color: #97805E ;color:white;padding: 20px;" href ="{{url('bible/dashboard/material/')}}">Dashboard Button Material</a>
           </div>
        </div>

        <!-- <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
             <div class="card"><bR>
               <a class="btn btn-" style="background-color: #97805E ;color:white;padding: 20px;" href ="{{url('bible/slider/material/')}}">Dashboard Slider Material</a>
           </div>
        </div> -->

      <br>

      
       <!--<div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('aspirant/daily/current/category/view')}}">Daily Current Affairs Category</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('aspirant/daily/current/view/one')}}">Daily Current Affairs Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
             <a class="btn btn-danger" href ="{{url('aspirant/subjects')}}">Subject Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('aspirant/chapters')}}">Chapter Details</a>
          </div>
        </div>
      </div>-->
      


      </div>

     
     
      
    </div>


@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  


});
</script>
@stop