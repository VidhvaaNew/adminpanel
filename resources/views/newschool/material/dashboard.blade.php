@extends('layouts.school_new')
@section('styles')  
    <meta http-equiv="refresh" content="15" > 
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Materail</h6>
</nav>
@stop
@section('content')

 <div class="container-fluid py-4">
    
      <div class="row mt-4">
       
       
      </div>
      <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/material/book/view/one')}}">Book Back Questions</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
             <a class="btn btn-danger" href ="{{url('school-v2/material/general/subject/entry')}}">General Study Subject</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/material/general/chapter/entry')}}">General Study Chapter</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/material/general/chapter/old/view/one')}}">General Study Materail</a>
          </div>
        </div>
      </div>
      <br>
       <div class="row">
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/daily/current/category/view')}}">Daily Current Affairs Category</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/daily/current/view/one')}}">Daily Current Affairs Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
             <a class="btn btn-danger" href ="{{url('school-v2/subjects')}}">Subject Details</a>
          </div>
        </div>
        <div class="col-xl-3 col-sm-6">
          <div class="card">
            <a class="btn btn-danger" href ="{{url('school-v2/chapters')}}">Chapter Details</a>
          </div>
        </div>
      </div>
      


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