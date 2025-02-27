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
                  <h6 class="mb-0">{{$planCode}}</h6><br>
                  
                </div>

                @php
                $planCode = $planCode;
                $from_date_time = $from_date_time;
                $to_date_time = $to_date_time;
                $downloadUrlSubscribed = url('/aspirant/enquiry/download/excel/1/' . $planCode . '/' . $from_date_time . '/' . $to_date_time);
                $downloadUrlNotSubscribed = url('/aspirant/enquiry/download/excel/2/' . $planCode . '/' . $from_date_time . '/' . $to_date_time);

                
                @endphp

                 <div class="col-6 d-flex justify-content-end align-items-center">
                  <div class="btn-group me-2">
                    <button class="btn btn-outline-success btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                      Download Excel
                    </button>
                    <ul class="dropdown-menu">
                      <li><a class="dropdown-item" href="{{ $downloadUrlSubscribed }}">Subscribed Users</a></li>
                      <li><a class="dropdown-item" href="{{ $downloadUrlNotSubscribed }}">Not Subscribed Users</a></li>
                    </ul>
                  </div>
                  @if($type == 'support')
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/digital/mongo/enquiry/one') }}?type={{$type}}">Back</a>
                  @else
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/digital/mongo/enquiry/one') }}?type={{$type}}">Back</a>
                  @endif
                  <label class="mb-0" style="font-size: 10px;">
                    <span style="font-size: 60px;">{{ $totalCount }}</span>
                  </label>
                </div>

              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0"></h6>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="card">
                      <div class="card-body p-3">
                          <div class="row">
                            <div class="col-8">
                              <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Subscribed Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$paid}}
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
                <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="card">
                      <div class="card-body p-3">
                          <div class="row">
                            <div class="col-8">
                              <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">UnSubscribed Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$unPaid}}
                                    <span class="text-success text-sm font-weight-bolder">+5%</span>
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
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Paid Status</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($payments as $user)
                          <tr>
                              <td>{{ $j }}</td>
                              <td> {{ $user['_id'] }}</td>
                              <?php 
                                if($user['user_name'] == "Vidhvaauser"){
                                  $whatName = (array_key_exists($user['user_mobile'], $whatsAppNames)) ? $whatsAppNames[$user['user_mobile']] : "Vidhvaauser"; 
                                  echo "<td><span style='color:#7d3c98'>WhatsApp</span>-".$whatName."</td>";
                                }
                                else{
                                  echo "<td>".$user['user_name']."</td>";
                                }
                              ?>
                              <td>{{ $user['user_mobile'] }}</td>
                              <td>{{ $user['user_email'] }}</td>
                              <td>
                                <?php  
                                  //$time = date_format(date_create($user['created_at']), 'Y-m-d H:i:s');
                                  echo $user['created_at']->toDateTime()->format("Y-m-d H:i:s");
                                ?>
                               </td>
                               <td>
                                 <?php 
                                    $status = (in_array($user['user_mobile'], $paidUsers)) ? true : false;
                                    if($status){
                                      echo "<span class='badge bg-gradient-success'>SUBSCRIBED</span>";
                                    }
                                    else {
                                      echo "<span class='badge bg-gradient-danger'>NOT</span>";
                                    }
                                 ?>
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
<script>
$(document).ready(function() 
{
  

  
  
}); 
</script>
@stop