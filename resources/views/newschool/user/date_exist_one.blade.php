@extends('layouts.school_new')
@section('styles')  
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Users List</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Date-wise Existing Users List</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/user/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "GET" action = "{{url('school-v2/user/date/exist/two')}}">
                <div class="row">
                    <div class="col-4">
                        <label>From Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control datepicker" placeholder="YYYY-MM-DD" id = "from_date" name = "from_date">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>To Date</label>
                        <div class="mb-3">
                          <input type="text" class="form-control datepicker" placeholder="YYYY-MM-DD" id = "to_date" name = "to_date">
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
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
    
    document.addEventListener("DOMContentLoaded", function() {
    flatpickr(".datepicker", {
      dateFormat: "Y-m-d",
      altInput: true,
      altFormat: "F j, Y",
      allowInput: true,
      defaultDate: null,
      position: "auto center",
      locale: {
        firstDayOfWeek: 1 // Monday as first day
      }
    });
  });
    
  </script>
@stop