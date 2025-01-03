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
                  <h6 class="mb-0">50-days winners resply</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>&nbsp;&nbsp;
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0"></h6>

           
              <div class="table-responsive">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                      <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">User Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Registered Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Allowed Users Count</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">City and District</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      <?php 
                          $j=0;
                          foreach($msgDetail as $msg)
                          {
                              $fromName   = $msg->from_user_name;
                              $fromMobile = $msg->from_user_mobile;
                              $regName    = "";
                              $usersCount = "";
                              $district   = "";
                              if($msg->msg_img_id != ""){
                                  $msgData    = json_decode($msg->msg_img_id);

                                  if($msgData != ""){
                                      if(!empty($msgData)){
                                        $regName    = $msgData->screen_0__0;
                                        $usersCount = $msgData->screen_0___1;
                                        $district   = $msgData->screen_0____2;
                                      }
                                  }
                              }

                              if($regName != ""  && $usersCount != ""){
                                  echo "<tr><td>" . ($j++) . "</td>";
                                  echo "<td>" . $fromName . "</td>";
                                  echo "<td>" . $fromMobile . "</td>";
                                  echo "<td>" . $regName . "</td>";
                                  echo "<td>" . $usersCount . "</td>";
                                  echo "<td>" . $district . "</td></tr>";
                              }
                              
                              
                          }

                      ?>
                      
                    
                     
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