@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Question Move</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/question/move/code/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> {{$insertCount}} Questions are moved successfully... </label> <br>
                </div>
                <div class="col-6 text-end">
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">

             
            </div>
          </div>
        </div>
      </div>
 
@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js" integrity="sha512-9DkJEmXbL/Tdj8b1SxJ4H2p3RCAXKsu8RqbznEjhFYw0cFIWlII+PnGDU2FX3keyE9Ev6eFaDPyEAyAL2cEX0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  
}); 
</script>
@stop