@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Details</h6><br>
                  
                </div>
                
                <div class="col-6 text-end">
                <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/plan/detail/entry')}}">New Plan</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/plan/dashboard')}}">Back</a>
                </div>
              </div>
              <br>

              
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <h6>Board : {{$boardCode}} - {{$boardName}}</h6>
              <h6>Standard : {{$standardCode}} - {{$standardName}}</h6>
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Delay Time</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Result Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                    <th>Status</th>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($planDetails as $planDetail)
                       
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{$planDetail->plan_code }}</td>
                            <td>{{$planDetail->plan_name}}<br>
                            Duration :{{$planDetail->plan_duration}}<br>
                            No.of.Days :{{$planDetail->no_of_days}}<br>
                            Amount : <b>{{$planDetail->plan_amount}}</b><br>
                            Start Date: {{date('d-m-Y', strtotime($planDetail->plan_start_date))}} <br>
                            End Date : {{date('d-m-Y', strtotime($planDetail->plan_end_date))}}</td>
                            <td>{{$planDetail->exam_start_delay_minutes}} minutes</td>
                                <td>
                                    @php($clrs = 'btn-warning')
                                    @if($planDetail->result_status == 'unpublish')
                                        @php($clrs = 'btn-info')
                                    @elseif($planDetail->result_status == 'publish')
                                         @php($clrs = 'btn-success')
                                    @endif
                                    <div class="btn-group">
                                        <button type="button" class="btn {{$clrs}} dropdown-toggle" data-bs-toggle="dropdown" id="dropdownMenuButton2" aria-haspopup="true" aria-expanded="false">{{ucwords($planDetail->result_status)}} <i class="mdi mdi-chevron-down"></i></button>
                                        <div class="dropdown-menu" style="">
                                            <button class="dropdown-item" id="rstatus_{{base64_encode($planDetail->id)}}" data-value="unpublish">Unpublish</button>
                                            <button class="dropdown-item" id="rstatus_{{base64_encode($planDetail->id)}}" data-value="publish">Publish</button>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @php($status = 'Waiting for Approved')
                                    @php($clrs = 'btn-warning')
                                    @if($planDetail->plan_status == 1)
                                        @php($status = 'Ready to publish')
                                        @php($clrs = 'btn-info')
                                    @elseif($planDetail->plan_status == 2)
                                         @php($status = 'Published')
                                         @php($clrs = 'btn-success')
                                    @elseif($planDetail->plan_status == 3)
                                         @php($status = 'Expired')
                                         @php($clrs = 'btn-danger')
                                    @endif
                                    <div class="btn-group">
                                        <button class="btn {{$clrs}} dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">{{$status}} <i class="mdi mdi-chevron-down"></i></button>
                                          <div class="dropdown-menu" style="">
                                            <button class="dropdown-item" id="status_{{base64_encode($planDetail->id)}}" data-value="0">Waiting for Approved</button> 
                                            <button class="dropdown-item" id="status_{{base64_encode($planDetail->id)}}" data-value="1">Ready to publish</button>
                                            <button class="dropdown-item" id="status_{{base64_encode($planDetail->id)}}" data-value="2">Published</button>
                                            <button class="dropdown-item" id="status_{{base64_encode($planDetail->id)}}" data-value="3">Expired</button>
                                        </div>
                                        
                                    </div>
                            </td>
                            <td>
                                <button class='btn btn-outline-warning' id='ad_{{base64_encode($planDetail->id)}}' title="Plan Payment Image">
                                    <i class="fa fa-tags" style="font-size:20px;"></i>
                                </button>&nbsp;
                                <button class='btn btn-outline-success' id='edit_{{base64_encode($planDetail->id)}}' title="Plan Edit">
                                    <i class="fas fa-edit" style="font-size:20px;"></i>
                                </button><br>
                                <button class='btn btn-outline-danger' id='view_{{base64_encode($planDetail->id)}}' title="Plan Details View">
                                    <i class="fa fa-eye" aria-hidden="true" style="font-size:20px;"></i>
                                </button>
                                <button class='btn btn-outline-primary' id='exam_list_{{base64_encode($planDetail->id)}}' title="Plam Exam List Details">
                                    <i class="fa fa-list" aria-hidden="true" style="font-size:20px;"></i>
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
            var gid         = this.id;
            var token       = "";
            var title1      = "Vidhvaa Plan";
            var redirectUrl = "";
            var code        = "";
            var status      = false;

            token = gid.split("ad_");
            

            if(token.length > 1) {
                code        = token[1];
                title1      = "Vidhvaa Ad Creation";
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/detail/ad/" + code;
                status      = true;
            }

            token = gid.split("edit_");
            
            if(token.length > 1) {
                code        = token[1];
                title1      = "Vidhvaa Edit Plan";
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/detail/edit/" + code;
                status      = true;
            }

            token = gid.split("view_");
            
            if(token.length > 1) {
                code        = token[1];
                title1      = "Vidhvaa View Plan";
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/detail/view-indv/" + code;
                status      = true;
            }

            token = gid.split("status_");
            
            if(token.length > 1) {
                code        = token[1];
                title1      = "Plan Change Status";
                var did     =$(this).data('value');
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/detail/status/" + code + "/" + did;
                status      = true;
            }

            token = gid.split("rstatus_");
            
            if(token.length > 1) {
                code        = token[1];
                title1      = "Plan Leader Board Publish Status";
                var did     = $(this).data('value');
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/detail/lbstatus/" + code + "/" + did;
                status      = true;
            }

            token = gid.split("exam_list_");
            
            if(token.length > 1) {
                code        = token[1];
                title1      = "Plan Exam List Show";
                redirectUrl = "<?php echo url('/'); ?>/school-v2/plan/exam/view/two-direct/" + code;
                status      = true;
            }

            if(status)
            {
                iziToast.question({
                      timeout: 20000,
                      close: false,
                      overlay: true,
                      displayMode: 'once',
                      id: 'exam',
                      zindex: 999,
                      title: title1,
                      message: 'Are you sure?',
                      position: 'center',
                      buttons: [
                          ['<button><b>YES</b></button>', function (instance, toast) {
                              window.location.href = redirectUrl;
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