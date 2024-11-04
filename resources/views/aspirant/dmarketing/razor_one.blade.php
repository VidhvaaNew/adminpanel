@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
                  <h6 class="mb-0">Enquired-Razor Pay</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/paid/one')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px"> </span></label> 
                </div>
              </div>
            </div>

            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0">Razor Pay Amount</h6>
              <div class="row">
                <div class="col-12 d-flex align-items-center">
                  <label></label>
                </div>
              </div>
              <br>
              <div class="row">
                
                
              </div>
              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Reply Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Amount</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pay Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                        
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                       @php ($j = 1)
                      @foreach($payData as $user)
                            <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $user['mobile'] }}</td>
                                <td> {{ $user['email'] }}</td>
                                <td>{{ $user['orderId'] }}</td>
                                <td>{{ $user['pay_id'] }}</td>
                                <td>{{ $user['amount'] }}</td>
                                <td>{{ $user['pay_status'] }}</td>
                                <td>{{ $user['status'] }}</td>
                                <td>{{ $user['created_at'] }}</td>
                             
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