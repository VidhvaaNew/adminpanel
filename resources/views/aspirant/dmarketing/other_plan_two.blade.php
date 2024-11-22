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
                  <h6 class="mb-0">Subscribe Other Plan Users</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/other-plan/two')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px"> </span></label> 
                </div>
              </div>
            </div>

            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0">Plan Code</h6>
              <div class="row">
                <div class="col-12 d-flex align-items-center">
                  <label>{{$planCode}}</label>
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
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Plan Code</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Plan Name</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Total Users</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Paid this Plan</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Percentage</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                       @php ($j = 1)
                       @foreach($finalData as $user)
                            <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $user['planCode'] }}</td>
                                <td>{{ $user['planName'] }}</td>
                                <td>{{ $user['total'] }}</td>
                                <td>{{ $user['paid'] }}</td>
                                <td>
                                <?php 
                                    $netPer = 0;
                                    if($user['total'] != "0" && $user['paid'] != "0"){
                                        $netPer = floatval($user['paid']) / floatval($user['total']);
                                        $netPer = $netPer * 100;
                                    }
                                    echo number_format((float)$netPer, 2, '.', '');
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