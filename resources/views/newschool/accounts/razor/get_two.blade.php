@extends('layouts.school_new')
@section('styles')  
    <style type="text/css">
      td {font-size: 14px;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Accounts</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">RazorPay Transaction Users</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/accounts/razor/check/one')}}">Back</a>
                </div>
              </div>

              <br>

              
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile No </th> 
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">E-Mail</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Payment Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order Id</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Net Amount</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Method</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Captured</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                     
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    @php ($j = 1)
                    @foreach($razorData as $user)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $user['userMobile'] }}</td>
                            <td>{{ $user['userEmail'] }}</td>
                            <td>{{ $user['payId'] }}<br>
                            <td>{{ $user['orderId'] }}<br>
                            <td>{{ $user['amount'] }}<br>
                            <td>{{ $user['method'] }}</td>
                            <td>{{ $user['payDate'] }}</td>
                            <td>{{ $user['captured'] }}</td>
                            <td>{{ $user['status'] }}</td>

                            <td>
                                <button class='btn btn-sm btn-outline-danger' id="view_{{base64_encode($user['payId'])}}">
                                    <i class="fa fa-eye fa-2x" aria-hidden="true"></i>
                                </button>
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
 

@stop
@section('scripts')
<?php
    if(session()->has('Result'))
    {
        $result  = session('Result');
        $status  = $result['Status'];
        $message = $result['Message'];
        if($status)
        {
            echo "<script>
            $(document).ready(function() 
            {
                iziToast.success({
                    title: 'OK',
                    position: 'center',
                    backgroundColor: '#cb0c9f',
                    titleColor: '#ffffff',
                    messageColor: '#ffffff',
                    message: '".$message."',
                });
            });
            </script>";
        }
        else 
        {
            echo "<script>
            $(document).ready(function() 
            {
                iziToast.error({
                    title: 'Error!',
                    position: 'center',
                    message: '".$message."',
                });
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
          iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Hey',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        
                        var code = nid[1];
                        window.location.href = "<?php echo url('/'); ?>/aspirant/accounts/razor/capture/" + code;
                       
             
                    }, true],
                    ['<button>NO</button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
             
                    }],
                ],
                onClosing: function(instance, toast, closedBy){
                    console.info('Closing | closedBy: ' + closedBy);
                },
                onClosed: function(instance, toast, closedBy){
                    console.info('Closed | closedBy: ' + closedBy);
                }
            });
            
        }

    });
}); 
</script>
@stop