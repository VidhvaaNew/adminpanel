@extends('layouts.school_new')
@section('styles')  
    <style type="text/css">
        table td {padding: 1px 6px !important;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">General Studies</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Chapter with PDF View</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('school-v2/material/general/chapter/old/entry')}}">New Entry</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Dashboard</a>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/material/general/chapter/old/view/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> <b>Category </b>    : {{$ctCode}} - {{$ctName}}</label> <br>
                  <label style="font-size: 18px;"> <b>Sub Category</b> : {{$exName}} </label> <br>
                  <label style="font-size: 18px;"> <b>Language</b>     : {{$lnCode}} - {{$lnName}} </label> <br>
                  <label style="font-size: 18px;"> <b>Subject</b>      : {{$sbName}} </label> 
                </div>
                <div class="col-6 text-end">
                </div>
              </div>

            </div>
            <div class="card-body px-4 pt-2 pb-2">
                
                <div class="table-responsive">
                    <table class="table table-striped align-items-center mb-0">
                      <thead>
                        <tr>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Chapter Code</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Chapter Name</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Download Status</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Lock Status</th>
                          <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                          <th class="text-secondary opacity-7"></th>
                        </tr>
                      </thead>
                      <tbody id="tbl_body">
                        
                        @php ($j = 1)
                        @foreach($chapters as $codes)
                            <tr>
                                <?php 
                                    $chapName    = (array_key_exists($codes->ch_code, $chapArray)) ? $chapArray[$codes->ch_code] : "-";
                                ?>
                                <td style="text-align: center;">{{ $j }}</td>
                                <td>{{ $codes->gs_code }}</td>
                                <td>{{ $codes->ch_code }}</td>
                                <td>{{ $chapName }}</td>
                                <td>{{ $codes->pdf_download_status === "0" ? "RESTRICT" : "DOWNLOAD" }}</td>
                                <td>{{ $codes->lock_status === "1" ? "ALLOW" : "LOCK" }}</td>
                                <td>{{ $codes->gs_status === "1" ? "ACTIVE" : "INACTIVE" }}</td>
                                <td>
                                   <button class='btn btn-sm btn-primary' id='view_{{base64_encode($codes->gs_code)}}'>
                                      <i class="fa fa-eye fa-2x" aria-hidden="true" style="font-size:15px;color:#ffffff"></i>
                                    </button>
                                    <button class='btn btn-sm btn-success' id='edit_{{base64_encode($codes->gs_code)}}'>
                                        <i class="far fa-edit" aria-hidden="true" style="font-size:15px;color:#ffffff"></i>
                                        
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
      </div>
 

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."'});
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
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/material/general/chapter/old/view/pdf/" + code;
        }

        var nid1=gid.split("edit_");
        if(nid1.length>1)
        {
            var code = nid1[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/material/general/chapter/old/edit/" + code;
        }
        
    });

  

  

  
}); 
</script>
@stop