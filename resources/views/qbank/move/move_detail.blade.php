@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Move Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">
  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center">
        <h6 class="mb-0">Question Move Detail</h6>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('qbank/question/move/one')}}">Back</a>
      </div>
    </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
    <table class="table table-striped align-items-center mb-0">
      <thead>
        <tr>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Type</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subject</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Bank Code</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">From No</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">To Number</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Comment</th>
          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
        </tr>
      </thead>
      <tbody id="tbl_body">
      @php 
        $j = 1;
      @endphp
      @foreach($moveDetail1 as $d)   
          <?php 
            $subCode = (array_key_exists($d->bank_code, $banks)) ? $banks[$d->bank_code] : "-";
            $subName = (array_key_exists($subCode, $subjects)) ? $subjects[$subCode] : "-";
          ?>     
          <tr>
              <td>{{ $j }}</td>
              <td>{{ $d->exam_type }}</td>
              <td>{{ $d->exam_code }}</td>
              <td>{{ ($d->ln_code == "LN01") ? "TAMIL" : "ENGLISH"}}</td>
              <td>{{ $subCode }} - {{ $subName }}</td>
              <td>{{ $d->bank_code }}</td>
              <td>{{ $d->from_number }}</td>
              <td>{{ $d->to_number }}</td>
              <td>{{ $d->exam_comment }}</td>
              <td>{{ $d->created_at }}</td>
          </tr>
          @php ($j++)
      @endforeach    
      </tbody>
    </table>
    
</div>
</div>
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