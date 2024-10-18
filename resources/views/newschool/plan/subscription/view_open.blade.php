@extends('layouts.open_view')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plans</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Subscribed Users</h6>
                </div>
              
            
                <div class="col-6 text-end">
                 <label style="font-size: 10px;"><span style="font-size: 60px">{{$totalCount}} </span></label> 
                 
                </div>
              </div>

              <br>


              <div class="row">
                <div class="col-12 align-items-left">
                  <label style="font-size: 12px;">{{$planCode}} </label> <br>
                  <label style="font-size: 12px;">{{$planName}} </label> <br>
                </div>
              
              </div>

              <div class="row">
                <div class="col-xl-2 col-sm-6 mb-xl-0 mb-4">
                  <div class="card">
                    <div class="card-body p-3">
                      <div class="row">
                        <div class="col-8">
                          <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">{{$oneDate}}</p>
                            <h5 class="font-weight-bolder mb-0">
                             {{$oneCount}}
                              <span class="text-success text-sm font-weight-bolder">+55%</span>
                            </h5>
                          </div>
                        </div>
                        <div class="col-4 text-end">
                          <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                            <i class="ni ni-money-coins text-lg opacity-10" aria-hidden="true"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-xl-2 col-sm-6 mb-xl-0 mb-4">
                  <div class="card">
                    <div class="card-body p-3">
                      <div class="row">
                        <div class="col-8">
                          <div class="numbers">
                            <p class="text-sm mb-0 text-capitalize font-weight-bold">{{$twoDate}}</p>
                            <h5 class="font-weight-bolder mb-0">
                             {{$twoCount}}
                              <span class="text-success text-sm font-weight-bolder">+6%</span>
                            </h5>
                          </div>
                        </div>
                        <div class="col-4 text-end">
                          <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                            <i class="ni ni-world text-lg opacity-10" aria-hidden="true"></i>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
               
                
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">State</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">ORDER</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">DATE</th>
                      
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($payments as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user->user_code }}</td>
                            <td> {{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}</td>
                            <td>    {{ $user->user_email }}</td>
                            <td>{{ $user->user_district }}</td>
                             <td>{{ $user->user_state }}</td>
                           
                            <td>{{ $user->register_no }}</td>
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
$(document).ready(function() 
{
  
}); 
</script>
@stop