@extends('layouts.school_new')
@section('styles')  
   <style type="text/css">
      .btn-style{ background-color: #1F618D ;color:white;text-transform: capitalize !important; font-size: 15px; }
   </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Live Online Exam</h6>
</nav>
@stop
@section('content')

 <div class="container-fluid py-4">
    
      <div class="row mt-4">
       
       
      </div>
      
      <br>
       <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('school-v2/online/code/view')}}">Add Question Code</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-style" href ="{{url('school-v2/online/question/view/one')}}">Add Question</a>
          </div>
        </div>
        
      </div>
      <br>
      
     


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