@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bible</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<style>
  .head
  {
    padding:50px;
  }
</style>
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Whatsapp Data</h6><br>
                  
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/whatsapp/view/one')}}">Back</a>&nbsp;&nbsp;
                  <label style="font-size: 10px;"><span style="font-size: 60px"> </span></label> 
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <h6 class="mb-0">{{$pageType}}</h6>
              <div class="table-responsive">
                <table class="table table-striped" >
                    <thead class="head">
                      <tr>
                        <th  class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mobile</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Msg Type</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Image Id</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Mode</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Data</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Action</th>
                        
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                      
                      @php ($j = 1)
                      @foreach($Data as $user)
                          @if($user['msgMode'] == "SEND")
                            <tr style="background: #CCD1D1  !important;">
                          @else
                            <tr>
                          @endif
                              <td>{{ $j }}</td>
                              <td id="mob_{{$j}}">{{ $user['mobileNo'] }}</td>
                              <td>{{ $user['msgType'] }}</td>
                              @if($user['msgType'] == "image")
                                <td><button class='btn btn-sm btn-danger' id="view_{{$user['msgImgId']}}">View Image</button></td>
                              @else
                                <td>{{ $user['msgImgId']}}</td>
                              @endif
                              <td>{{ $user['msgDate']}}</td>
                              <td>{{ $user['msgMode'] }}</td>
                              <td style="white-space: pre-wrap;"><div style='width:320px;word-wrap: break-word;'>{{ $user['msgData'] }}</div></td>
                              <td><button class='btn btn-sm btn-primary' id="reply_{{$j}}">Reply</button></td>
                          </tr>

                          @php ($j++)
                      @endforeach
                     
                    </tbody>
                  </table>

                  {{$Data->links('vendor.pagination.softui')}}
                  
                </div>


            </div>
          </div>
        </div>
      </div>

<div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document"  style="width:1250px !important;">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="modal-title-default">Image </h6>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
          <iframe id="iframeModalWindow" height="900px" width="900px" src="" name="iframe_modal"></iframe>
      </div>
    </div>
  </div>
</div>


 

@stop
@section('scripts')
 
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>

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
            iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff', messageColor: '#ffffff',
                                    message: '".$message."' });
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
            var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/image?id=" + code;
            var strWindowFeatures = "location=yes,height=600,width=600,scrollbars=yes,status=yes";
            window.open(url, 'Whatsapp Images', strWindowFeatures);
        }

        var nid1=gid.split("reply_");
        if(nid1.length>1)
        {
            var code = nid1[1];
            var mob  = $('#mob_' + code).text();
            var url = "<?php echo url('/'); ?>/aspirant/whatsapp/view/three?user_mobile=" + mob;
            window.open(url,"_self")
        }
    });
}); 
</script>
@stop