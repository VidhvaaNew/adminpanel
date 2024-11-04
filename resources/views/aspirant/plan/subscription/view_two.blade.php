@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
                @php($plnCode = base64_encode($planCode))
                <?php $dwnUrl  = url('/')."/aspirant/plan/subscribe/download/".$plnCode; ?>
            
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{$dwnUrl}}">Download Excel</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/subscribe/view/one')}}">Back</a>
                </div>
              </div>
           

              <br>


             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Plan Name : {{$planName}} </label> <br>
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{base64_encode($planCode)}}" />
                </div>
                <div class="col-6 text-end">
                  
                </div>
              </div>

               <div class="row">
                <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="card">
                      <div class="card-body p-3">
                          <div class="row">
                            <div class="col-8">
                              <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Active Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$activeCount}}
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
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Expired Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$expiredCount}}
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
                <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                    <div class="card">
                      <div class="card-body p-3">
                          <div class="row">
                            <div class="col-8">
                              <div class="numbers">
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Total Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$totalCount}}
                                    <span class="text-success text-sm font-weight-bolder">+20%</span>
                                </h5>
                              </div>
                            </div>
                            <div class="col-4 text-end">
                                <div class="icon icon-shape bg-gradient-primary shadow text-center border-radius-md">
                                  <i class="ni ni-paper-diploma text-lg opacity-10" aria-hidden="true"></i>
                                </div>
                            </div>
                          </div>
                      </div>
                    </div>
                </div>
              </div>
              <div class="row">
                  <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                      <div class="card-body p-3">
                    <?php 
                        foreach($cityDetail as $ct){
                            echo "<label style='font-size:18px;'>".$ct->user_district ."-->". $ct->mx_count ."</label>&nbsp;&nbsp;&nbsp;";
                        }
                    ?>
                      </div></div>
                  </div>
              </div>
              <br>
              <div class="row">
                  <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                    <div class="card">
                      <div class="card-body p-3">
                      <?php 
                          foreach($paymentDetail as $ct){
                              echo "<label style='font-size:18px;'>".$ct->net_amount ."-->". $ct->mx_count ."</label>&nbsp;&nbsp;&nbsp;";
                          }
                      ?>
                      </div></div>
                  </div>
              </div>
              <div class="table-responsive">
              <table id="data_table" class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">CODE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">NAME</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">MOBILE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">EMAIL</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">DIST</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">STATE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REG.DATE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">EXP.DATE</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">REG.NO</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">AMT</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">STATUS</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($payments as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>
                              <?php 
                                echo $user->user_code;
                                if(floatval($user->id) < 26286){
                                  echo "-Old";
                                }  
                              ?>

                            </td>
                            <td>{{ $user->user_name }}</td>
                            <td>{{ $user->user_mobile }}</td>
                            <td>{{ $user->user_email }}</td>
                            <td>{{ $user->user_district }}</td>
                            <td>{{ $user->user_state }}</td>
                            <td>{{ $user->reg_date}}</td>
                            <td>{{ $user->exp_date}}</td>
                            <td>{{ $user->register_no}}</td>
                            <td>{{ $user->net_amount}}</td>
                            @if($user->plan_status == "1")
                              <td><span class="badge bg-gradient-success">ACTIVE</span></td>
                            @else
                              <td><span class="badge bg-gradient-danger">EXPIRED</span></td>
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

 <!-- <script src="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css"></script> -->
  <!-- <script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script> -->
  <script src="{{ asset('assets/js/dataTables.min.js') }}"></script>
  <link href="{{asset('assets/css/dataTables.min.css')}}" rel="stylesheet" />
<script>
$(document).ready(function() 
{
  let table = new DataTable('#data_table');
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/schedule/result/individual/" + plan + "/" + exam + "/" + code;
        }

       
        
    });
}); 
</script>
@stop