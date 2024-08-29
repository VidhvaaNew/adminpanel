@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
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
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school/user/date/exist/download')}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/user/dashboard')}}">Back</a>
                </div>
              </div>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Board</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Standard</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Group</th>
                       <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Disctrict</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                         <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody>
                    @php ($j = 1)
                    @foreach($userDetail as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user->user_code }}</td>
                            <td>{{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}</td>
                            <td>{{ $user->user_email }}</td>
                            <td>{{ $user->board_code }}</td>
                            <td>{{ $user->standard_code }}</td>
                            <td>{{ $user->group_code }}</td>
                            <td>{{ $user->user_district }}</td>
                            <td>{{ $user->user_state }}</td>
                            <td>{{ $user->created_at }}</td>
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
<script>
    

    
  </script>
@stop