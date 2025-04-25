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
    <?php 
      $paidUsers = json_decode(json_encode($paidUsers), true);

    ?>
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Demo Exam Written Users</h6><br>
                  
                </div>

               

                 <div class="col-6 d-flex justify-content-end align-items-center">
                  <div class="btn-group me-2">
                    
                    <ul class="dropdown-menu">
                    
                    </ul>
                  </div>
                  
                  <label class="mb-0" style="font-size: 10px;">
                    <span style="font-size: 60px;">Total : {{$writTotal}}</span>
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
                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Paid Users</p>
                                <h5 class="font-weight-bolder mb-0">{{$paidTotal}}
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
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">District</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Organization</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mark</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Time Taken</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Written Time</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Paid</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Paid Date</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($examWrittenUsers as $user)
                          <tr>

                            <?php 
                                  $paid = "";
                                  $plRegDate = "";
                                  $userName = $user->user_name;
                                  if($user->user_code != "")
                                  {
                                      $object = array_column($paidUsers, null, 'user_code')[$user->user_code] ?? false;
                                      if($object != false){
                                          $paid = "<span class='badge bg-gradient-success'>PAID</span>";
                                          $plRegDate = $object['plan_registered_date'];
                                      }
                                  }
                                  
                                  if($userName == "")
                                  {
                                      $userName = (array_key_exists($user->user_mobile, $whatData)) ? $whatData[$user->user_mobile] : "-";
                                  }

                                  $timeTaken = "";
                                  if($user->time_taken != ""){
                                    $timeTaken = number_format((float)$user->time_taken, 4, '.', '');
                                  }
                                  
                            ?>
                              <td>{{ $j }}</td>
                              <td> {{ $user->user_mobile }}</td>
                              <td> {{ $userName }}</td>
                              <td> {{ $user->user_district }}</td>
                              <td> {{ $user->user_organization }}</td>
                              <td> {{ $user->user_mark }}</td>
                              <td> {{ $user->user_board }}</td>
                              <td> {{ $user->ln_code }}</td>
                              <td> {{ $timeTaken }}</td>
                              <td> {{ $user->created_at }}</td>
                              <td> {!! $paid !!}</td>
                              <td> {{ $plRegDate }}</td>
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