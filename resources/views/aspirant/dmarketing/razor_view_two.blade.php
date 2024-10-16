@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">RazorPay</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">RazorPay</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/razor/paid/one')}}">Back</a>&nbsp;&nbsp;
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
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Email</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Reply Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Amount</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder" style="display:none;"></th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder" >Notes</th>
                        
                        
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                       @php ($j = 1)
                       @foreach($payData as $user)
                            <tr>
                                <td>{{ $j }}</td>
                                <td>{{ $user['mobile'] }}</td>
                                <td>{{ $user['email'] }}</td>
                                <td>{{ $user['orderId'] }}</td>
                                <td>{{ $user['pay_id'] }}</td>
                                <td>
                                  <?php
                                      $amount = $user['amount'];
                                      if($user['amount'] != "0" || $user['amount'] != ""){
                                          $amount = $user['amount'] / 100;
                                      }
                                      echo $amount;
                                  ?>
                                </td>
                                <td>{{ $user['created_at'] }}</td>
                                
                                @if($user['status'] == "1")
                                  <td><span class="badge bg-gradient-success">ACTIVE</span></td>
                                @else
                                  <td><span class="badge bg-gradient-danger">STILL NOT OPEN</span></td>
                                @endif
                                <td style="display: none;" id='notes_{{$j}}'>{{ json_encode($user['notes']) }}</td>
                                <td style='text-align:center;'>
                                    <button class='btn btn-icon btn-primary btn-round btn-sm' id='ntBtn_{{$j}}'>
                                        <span class='btn-inner--icon'><i class='ni ni-diamond'></i></span>
                                    </button></td>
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

<div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document"  style="width:1250px !important;">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="modal-title-default">Notes </h6>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
          <pre>
          <p id = "note_detail"></p>
          </pre>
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
  $('#tbl_body').delegate('button', 'click', function(e) {
      e.preventDefault();
      var gid = this.id;
      if(gid.indexOf("ntBtn_") !== -1){
          nid = gid.split("ntBtn_");
          var data = $('#notes_' + nid[1]).text();
          $("#note_detail").html(data);
          $('#modal-default').modal('show');
      }
  });

  
  
}); 
</script>
@stop