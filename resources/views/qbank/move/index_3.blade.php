@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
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
        <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('qbank/question/move/one')}}">Back</a>
      </div>
    </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
    <br>
    <br>
    <div class="row">
        <div class="col-12 text-center">
          <?php  
            if($status) {
                echo "<span class='badge bg-gradient-success'>". $output. "</span>";
            }
            else {
                echo "<span class='badge bg-gradient-danger'>". $output. "</span>";
            }

          ?>
             
        </div>
    </div>
  </div>
</div>
</form>
</div>
</div>
 
@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script>
$(document).ready(function() 
{
  
  

}); 
</script>
@stop