@extends('layouts.tcall')
@section('styles')  
    <!-- Latest compiled and minified CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/gh/gitbrent/bootstrap4-toggle@3.6.1/css/bootstrap4-toggle.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" integrity="sha512-aOG0c6nPNzGk+5zjwyJaoRUgCdOrfSDhmMID2u4+OIslr0GjpLKo7Xm0Ao3xmpM4T8AmIouRkqwj1nrdVsLKEQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style type = "text/css">
        table, th, td {font-size:14px; padding: 1px 2px !important; border-bottom-width: 0px !important;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">TeleCalling</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Completed Call Report</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">
  <div class="card-header pb-0">
      <div class="row">
          <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 ">
              <h5>From Date : {{$dateFrom}}</h5>
              <h5>To Date : {{$dateTo}}</h5>
          </div>
      </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
      <div class="row">
        <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 ">
            <div class="table-responsive">
              <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>NO</th>
                      <th>Name</th>
                      <th>Mobile</th>
                      <th>Email</th>
                      <th>Status</th>
                      <th>Remarks</th>
                      <th>Date</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                  <?php
                    $str = "";
                    $j = 1;
                    foreach($userDetail as $d)
                    {
                       $str .= "<tr><td>".$j."</td><td id='uname_".$d->trans_id."'>".$d->user_name."</td>";
                       $str .= "<td id='umob_".$d->trans_id."'>".$d->user_mobile."</td>";
                       $str .= "<td >".$d->user_email."</td>";
                       $str .= "<td>".$d->call_status."</td>";
                       $str .= "<td>".$d->agent_remarks."</td>";
                       $str .= "<td>".$d->updated_at."</td>";
                       $str .= "<td><button class='btn btn-success btn-small' id='edit_".$d->trans_id."' 
                                style = 'padding:3px 8px !important; margin-bottom:2px !important;'>Edit</button></td>";
                       $str .= "</tr>";
                       $j++;
                    }
                    echo $str;
                  ?>
                  </tbody>
              </table>
            </div>
        </div>
      </div>
  </div>
</div>
</div>
</div>

 <!-- Modal -->
<div class="modal fade" id="exampleModalMessage" tabindex="-1" role="dialog" aria-labelledby="exampleModalMessageTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Edit Process</h5>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <h5>Name : <span id = "uname1"></span></h5>
        <h5>Mobile : <span id = "umob1"></span></h5>
        
          <input type="hidden" name="_token" value="{{ csrf_token() }}" />
          <input type="hidden" name="trans_id"    id = "trans_id"    value="" />
          <input type="hidden" name="user_mobile" id = "user_mobile" value="" />
          <input type="hidden" name="date_from"   id = "date_from"   value="{{$dateFrom}}" />
          <input type="hidden" name="date_to"     id = "date_to"     value="{{$dateTo}}" />
          <input type="hidden" name="call_status1" id = "call_status1" value="{{$callStatus}}" />

          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Status</label>
            <select class = "form-control" id = "call_status" name = "call_status">
              <option value = "COMPLETED">COMPLETED</option>
              <option value = "PENDING">PENDING</option>
            </select>
            
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Remarks</label>
            <textarea class="form-control" id="call_remarks" name="call_remarks"></textarea>
          </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn bg-gradient-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn bg-gradient-primary" id = "updateBtn">Update</button>
      </div>
      
    </div>
  </div>
</div>

@stop
@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<!-- (Optional) Latest compiled and minified JavaScript translation files -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/i18n/defaults-*.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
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
  $('#current_date').datetimepicker({
        format: 'YYYY-MM-DD'
  });

  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("edit_");
        if(nid.length>1)
        {

            var code = nid[1];
            var uName   = $('#uname_' + code).text();
            var uMobile = $('#umob_' + code).text();
            
            $('#uname1').text(uName);
            $('#umob1').text(uMobile);
            $('#trans_id').val(code);
            $('#user_mobile').val(uMobile);
            $('#exampleModalMessage').modal('show');
        } 
                    
    });

  $("#updateBtn").click(function(e){
        e.preventDefault();

        var tId  = $("#trans_id").val();
        var uMob = $("#user_mobile").val();
        var cSts = $("#call_status").val();
        var cRem = $("#call_remarks").val();
        var dFrm = $("#date_from").val();
        var dTo  = $("#date_to").val();
        var cSt  = $("#call_status1").val();

        if(tId == ""){
          iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Trans Id is empty.."  });
          return false;
        }

        if(uMob == ""){
          iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Mobile No is empty.."  });
          return false;
        }

        if(cSts == ""){
          iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Call Status is empty.."  });
          return false;
        }

        if(cRem == ""){
          iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Call Remarks is empty.."  });
          return false;
        }

        $.ajax({
            url: "{{url('tcall/inbound/calls/ajax/update')}}",
            type: "POST",
            dataType: "json",
            data: {"trans_id": tId, "user_mobile": uMob, "call_status":cSts, "call_remarks": cRem, "date_from": dFrm, 
                  "date_to" : dTo, "call_status1" :  cSt, "_token": "{{ csrf_token() }}"},
            success: function(response){
                if(response.Status){
                  iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f',
                    titleColor: '#ffffff', messageColor: '#ffffff', message: response.Message});

                  var str  = "";
                  var j = 1;
                  for(var i = 0; i < response.Data.length; i++)
                  {
                      var item = response.Data[i];
                      str += "<tr>";
                      str += "<td>" + (j++) + "</td>";
                      str += "<td id='uname_" + item['trId'] +"'>" + item['uName'] + "</td>";
                      str += "<td id='umob_" + item['trId'] +"'>" + item['uMobile'] + "</td>";
                      str += "<td>" + item['uEmail'] + "</td>";
                      str += "<td>" + item['cStatus'] + "</td>";
                      str += "<td>" + item['aRem'] + "</td>";
                      str += "<td>" + item['aUpt'] + "</td>";
                      str += "<td><button class='btn btn-success btn-small' id='edit_" + item['trId'] + "' ";
                      str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>Edit</button></td>";
                      str += "</tr>";
                  }

                  $('#tbl_body').html(str);
                  $("#call_remarks").val("")
                  $('#exampleModalMessage').modal('hide');
                  return false;
                }

                iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
                $("#call_remarks").val("")
                $('#exampleModalMessage').modal('hide');
            },
            error: function(error){
                 console.log("Error:");
                 console.log(error);
            }
        });
    });

  
    
}); 
</script>
@stop