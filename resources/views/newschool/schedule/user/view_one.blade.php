@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Schedule Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Users List</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/user/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "GET" action = "{{url('school-v2/schedule/user/change-date-two')}}">
                <div class="row">
                    <div class="col-4">
                        <label>Mobile No</label>
                        <div class="mb-3">
                          <input type="text" class="form-control" placeholder="98xxx xxxxx" id = "user_mobile" name = "user_mobile">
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
<?php
  if(session()->has('result'))
  {
      $result  = session('result');
      $status  = $result['output'];
      $message = $result['msg'];
      if($status)
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.success({
                  title: 'OK',
                  position: 'center',
                  backgroundColor: '#cb0c9f',
                  titleColor: '#ffffff',
                  messageColor: '#ffffff',
                  message: '".$message."',
              });
          });
          </script>";
      }
      else 
      {
          echo "<script>
          $(document).ready(function() 
          {
              iziToast.error({
                  title: 'Error!',
                  position: 'center',
                  message: '".$message."',
              });
          });
          </script>";
      }
      session()->forget('result');
  }
?>
<script>
    

    
  </script>
@stop