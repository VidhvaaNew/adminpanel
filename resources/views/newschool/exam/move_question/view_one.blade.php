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
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/notification/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "POST" action = "{{url('school-v2/question/move/code/two')}}">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select TFrom Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id = "from_exam_type" name = "from_exam_type">
                              <option value = "-">Select Move Exam Type</option>
                              <option value = "DAILY">Daily Task</option>
                              <option value = "MODEL">Model Exam</option>
                              <option value = "ONLINE">Online Exam</option>
                              <option value = "SCHEDULE">Schedule Exam</option>
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select To Exam Type</label>
                        <div class="mb-3">
                          <select class="form-control" id = "exam_type" name = "exam_type">
                              <option value = "-">Select Move Exam Type</option>
                              <option value = "DAILY">Daily Task</option>
                              <option value = "MODEL">Model Exam</option>
                              <option value = "ONLINE">Online Exam</option>
                              <option value = "SCHEDULE">Schedule Exam</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <label for="exam_code">Enter Move Exam Code </label>
                        <div class="mb-3">
                            <input type = "text" id = "exam_code" name = "exam_code" class="form-control">
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <label>Select Language</label>
                        <div class="mb-3">
                          <select class="form-control" id = "ln_code" name = "ln_code">
                              <option value = "-">----Select----</option>
                              <option value = "LN01">Tamil</option>
                              <option value = "LN02">English</option>
                          </select>
                        </div>
                    </div>
                    <div class="col-xs-12 col-sm-12 col-md-4 col-lg-4">
                        <label for="exam_code">Enter Question Code Series </label>
                        <div class="mb-3">
                            <input type = "text" id = "qs_code" name = "qs_code" class="form-control">
                        </div>
                    </div>
                </div>
                <hr>


                <div class="row">
                    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <label for="exam_code">Question Codes (separated by comma) </label>
                        <div class="mb-3">
                            <textarea id = "t1" name = "t1" class="form-control" rows="10"></textarea> 
                        </div>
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
      </div>
 

@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  

  
}); 
</script>
@stop