@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Based Exam View</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/plan/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "GET" action = "{{url('school/plan/exam/view/two')}}">
  
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Board</label>
                        <div class="mb-3">
                          <select class="form-control" id= "board_code" name = "board_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($board as $cat)
                                <option value = '{{$cat->board_code}}'>{{$cat->board_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Standard</label>
                        <div class="mb-3">
                          <select class="form-control" id= "standard_code" name = "standard_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($standard as $sub)
                                <option value = '{{$sub->standard_code}}'>{{$sub->standard_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-4">
                        <label>Medium</label>
                        <div class="mb-3">
                          <select class="form-control" id= "language_code" name = "language_code">
                              <option value = ''>-----Select-----</option>
                              @foreach($languages as $sub)
                                <option value = '{{$sub->language_code}}'>{{$sub->language_name}}</option>
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>

                
                <hr>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-6 col-lg-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                </div>
              </form>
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