@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Work From Home</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Work Allocation-View</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school-v2/wfh/allocate/entry')}}">Entry</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/wfh/allocate/view/one')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <h5>User Name : {{$userName}} </h5>
                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                        <thead>
                          <tr>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Name</th>
                            <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Allocate Status</th>
                          </tr>
                        </thead>
                        <tbody id="tbl_body">
                          
                          @php ($j = 1)
                          @foreach($allocateDetail as $user)
                              <tr>
                                  <td>{{ $j }}</td>
                                  <td>{{ $user->exam_code }}</td>
                                  <td> {{ $user->exam_name }}</td>
                                  <td>
                                        @if($user->allocated_status == "1")
                                            <label>Allocated</label>
                                        @elseif($user->allocated_status == "2")
                                            <label>Completed</label>
                                        @elseif($user->allocated_status == "3")
                                            <label>Stopped</label>
                                        @endif
                                  </td>
                                 

                              </tr>

                              @php ($j++)
                          @endforeach
                         
                        </tbody>
                      </table>

                    
                      
              </div>

            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<?php
    if(session()->has('Result'))
    {
        $result  = session('Result');
        $status  = $result['Status'];
        $message = $result['Message'];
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
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."'});
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{

  

  
  

  
}); 
</script>
@stop