@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bible</li>
  </ol>
  <h6 class="font-weight-bolder mb-0"></h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">

  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center">
        <h6 class="mb-0">User Enquiry</h6>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/digital/dashboard')}}">Back</a>
      </div>
    </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
            <label>Mobile Number</label>
            <div class="mb-3">
              <input type = "number" class="form-control" id= "user_mobile" name = "user_mobile" />
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
            <label>Password</label>
            <div class="mb-3">
              <input type = "password" class="form-control" id= "user_pwd" name = "user_pwd" />
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
          <br>
           <button class="btn btn-primary font-weight-bold" id = "getDetail">Get Details</button>
        </div>
    </div>

    <br>
    <div class="row">
      <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 ">
          <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <tbody id = "tbl_body">
               
              </tbody>
            </table>
          </div>
      </div>
    </div>

    <div class="row" id = "id_plans">
      <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 text-center">
          <span class="btn font-weight-bold bg-gradient-danger">Plans</span>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 ">
          <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <thead id = "tbl_head_plan">
               
              </thead>
              <tbody id = "tbl_body_plan">
               
              </tbody>
            </table>
          </div>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-12 col-xs-12 col-md-6 col-lg-6 ">
          <div class="table-responsive">
            <table class="table table-striped" width="100%" cellspacing="0" id = "tbl_marks">
              
            </table>
          </div>
      </div>
      <div class="col-sm-12 col-xs-12 col-md-6 col-lg-6 ">
          <div class="table-responsive">
            <table class="table table-striped" width="100%" cellspacing="0" id = "tbl_logs">
              
            </table>
          </div>
      </div>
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

  $("#id_plans").hide();
  
  $("#getDetail").click(function(e){
      e.preventDefault();

      var uMob = $("#user_mobile").val();
      var uPwd = $("#user_pwd").val();

      if(uMob == ""){
        iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Mobile No is empty.."  });
        return false;
      }

      if(uPwd == ""){
        iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Password is empty.."  });
        return false;
      }

      $.ajax({
            url: "{{url('bible/digital/user/get-detail')}}",
            type: "POST",
            dataType: "json",
            data: {"user_mobile": uMob, "user_pwd":uPwd, "_token": "{{ csrf_token() }}"},
            success: function(response){

                if(response.Status){
                      str = "<tr><th>CODE</th><th>NAME</th><th>MOBILE</th><th>EMAIL</th><th>DISTRICT</th><th>STATE</th><th>OTP</th><th>MODE</th><th>REG.NO</TH><th>ANDROID VERSION</TH>";
                      str += "<th>PACKAGES</th></tr>";

                      var item = response.Data;
                      str += "<tr><td id='cd_" + item['code'] +"'>" + item['code'] + "</td>";
                      str += "<td>" + item['name'] + "</td>";
                      str += "<td>" + item['mobile'] + "</td>";
                      str += "<td>" + item['email'] + "</td>";
                      str += "<td>" + item['dist'] + "</td>";
                      str += "<td>" + item['state'] + "</td>";
                      str += "<td>" + item['otp'] + "</td>";
                      str += "<td>" + item['type'] + "</td>";
                      str += "<td>" + item['mpin'] + "</td>";
                      str += "<td>" + item['ver'] + "&nbsp;&nbsp;&nbsp;";
                      str += "<span class='badge bg-gradient-primary'>Current Version : 6</span></td>";
                      str += "<td><button class='btn btn-success btn-small' id='view_" + item['code'] + "' ";
                      str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                      str += "</tr>";
                      $('#tbl_body').html(str);
                      
                      return false;
                }

                iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
            },
            error: function(error){
                 console.log("Error:");
                 console.log(error);
            }
        });
  });

  $('#tbl_body').delegate('button', 'click', function(e) {
      e.preventDefault();
      var gid=this.id;
      var nid=gid.split("view_");
      if(nid.length<=1) {
          return false;
      } 

      var uCode = nid[1];
      $.ajax({
            url: "{{url('bible/digital/user/get-plan-detail')}}",
            type: "POST",
            dataType: "json",
            data: {"user_code": uCode, "_token": "{{ csrf_token() }}"},
            success: function(response){

                if(response.Status){
                      $("#id_plans").show('slow');
                      var str  = "";
                      var hdr  = "";
                      var j = 1;
                      
                      for(var i = 0; i < response.Data.length; i++)
                      {
                          var item = response.Data[i];
                          var stat = "EXPIRED";
                          if(item['plStatus'] == "1"){
                              stat = "LIVE";
                          }
                          str += "<tr>";
                          str += "<td>" + (j++) + "</td>";
                          str += "<td>" + item['pCode'] + "</td>";
                          str += "<td>" + item['pName'] + "</td>";
                          str += "<td>" + item['regNo'] + "</td>";
                          str += "<td>" + item['rgDate'] + "</td>";
                          str += "<td>" + item['expDate'] + "</td>";
                          str += "<td>" +  stat + "</td>";
                          str += "<td><button class='btn btn-danger' id='view_" + item['pCode'] + "' ";
                          str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                          str += "</tr>";
                      }

                      hdr += "<tr><th>No</th><th>Plan Code</th>";
                      hdr += "<th>Plan Name</th><th>Register No</th><th>Registered Date</th>";
                      hdr += "<th>End Date</th><th>Status</th><th>View</th></tr>";
                      $('#tbl_head_plan').html(hdr);
                      $('#tbl_body_plan').html(str);
                      
                      return false;
                }

                iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
            },
            error: function(error){
                 console.log("Error:");
                 console.log(error);
            }
        });
                  
  });

  $('#tbl_body_plan').delegate('button', 'click', function(e) {
      e.preventDefault();
      var gid=this.id;
      var nid=gid.split("view_");
      if(nid.length<=1) {
          return false;
      } 

      var uCode = nid[1];
      alert(uCode);
      /*$.ajax({
            url: "{{url('bible/digital/user/get-plan-detail')}}",
            type: "POST",
            dataType: "json",
            data: {"user_code": uCode, "_token": "{{ csrf_token() }}"},
            success: function(response){

                if(response.Status){
                      $("#id_plans").show('slow');
                      var str  = "";
                      var hdr  = "";
                      var j = 1;
                      
                      for(var i = 0; i < response.Data.length; i++)
                      {
                          var item = response.Data[i];
                          var stat = "EXPIRED";
                          if(item['plStatus'] == "1"){
                              stat = "LIVE";
                          }
                          str += "<tr>";
                          str += "<td>" + (j++) + "</td>";
                          str += "<td>" + item['pCode'] + "</td>";
                          str += "<td>" + item['pName'] + "</td>";
                          str += "<td>" + item['regNo'] + "</td>";
                          str += "<td>" + item['rgDate'] + "</td>";
                          str += "<td>" + item['expDate'] + "</td>";
                          str += "<td>" +  stat + "</td>";
                          str += "<td><button class='btn btn-danger' id='view_" + item['pCode'] + "' ";
                          str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                          str += "</tr>";
                      }

                      hdr += "<tr><th>No</th><th>Plan Code</th>";
                      hdr += "<th>Plan Name</th><th>Register No</th><th>Registered Date</th>";
                      hdr += "<th>End Date</th><th>Status</th><th>View</th></tr>";
                      $('#tbl_head_plan').html(hdr);
                      $('#tbl_body_plan').html(str);
                      
                      return false;
                }

                iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
            },
            error: function(error){
                 console.log("Error:");
                 console.log(error);
            }
        });*/
                  
  });
  
  
}); 
</script>
@stop