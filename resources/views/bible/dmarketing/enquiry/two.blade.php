@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Jesus: The Messenger</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Enquired Users</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/enquiry/one')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px">{{$totalCount}} </span></label> 
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0">{{$pageType}}</h6>
              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Trans Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">PAY STATUS</th>
                        @if($pageType == "FREE_TRAIL")
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mark</th>
                        @endif
                        @if($pageType == "LDC_COLLEGE")
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Department</th>
                        @endif
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($payments as $user)
                          <tr>
                              <td>{{ $j }}</td>
                              <td>{{ $user->trans_id }}</td>
                              <td> {{ $user->user_name }}</td>
                              <td>{{ $user->user_mobile }}</td>
                              <td>{{ $user->user_email }}</td>
                              <td>{{ $user->created_at }}</td>
                              <td>{{ $user->pay_status }}</td>
                              @if($pageType == "FREE_TRAIL")
                                <td>{{ $user->user_grade }}</td>
                              @endif
                              @if($pageType == "LDC_COLLEGE")
                                <td>{{ $user->user_dept }}</td>
                              @endif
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
<script>
$(document).ready(function() 
{
  

  
  
}); 
</script>
@stop