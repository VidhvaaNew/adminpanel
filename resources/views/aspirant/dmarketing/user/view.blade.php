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
        <h6 class="mb-0">User Enquiry</h6>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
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
      <div class="col-sm-12 col-xs-12 col-md-4 col-lg-4 ">
          <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <tbody id = "tbl_body">
               
              </tbody>
            </table>
          </div>
      </div>

      <div class="col-sm-12 col-xs-12 col-md-8 col-lg-8 ">
          <div class="table-responsive" id="accordion">
            <div id="plans">
              </div>
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <thead id = "tbl_head_plan">
               
              </thead>
              <tbody id = "tbl_body_plan">
               
              </tbody>
            </table>
            
            <div id="results">
              </div>
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <thead id = "tbl_head_res">
               
              </thead>
              <tbody id = "tbl_body_res">
               
              </tbody>
            </table>
            <div id = logs>
            </div>
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <thead id = "tbl_head_log">
               
              </thead>
              <tbody id = "tbl_body_log">
               
              </tbody>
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
<link href="{{asset('assets/css/jquery-ui.css')}}" rel="stylesheet" />
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
<script>
$(document).ready(function() 
{
  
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
            url: "{{url('aspirant/digital/user/get-detail')}}",
            type: "POST",
            dataType: "json",
            data: {"user_mobile": uMob, "user_pwd":uPwd, "_token": "{{ csrf_token() }}"},
            success: function(response){

                if(response.Status){
                      var item = response.Data;
                      str  = "<tr><th>CODE</th><td id='cd_" + item['code'] +"'>" + item['code'] + "</td></tr>";
                      str += "<tr><th>NAME</th><td>" + item['name'] + "</td></tr>";
                      str += "<tr><th>MOBILE</th><td>" + item['mobile'] + "</td></tr>";
                      str += "<tr><th>EMAIL ID</th><td>" + item['email'] + "</td></tr>";
                      str += "<tr><th>DISTRICT</th><td>" + item['dist'] + "</td></tr>";
                      str += "<tr><th>STATE</th><td>" + item['state'] + "</td></tr>";
                      str += "<tr><th>OTP</th><td>" + item['otp'] + "</td></tr>";
                      str += "<tr><th>MODE</th><td>" + item['type'] + "</td></tr>";
                      str += "<tr><th>M-PIN</th><td>" + item['mpin'] + "</td></tr>";
                      str += "<tr><th>ANDROID VERSION</th><td>" + item['ver'] + "&nbsp;&nbsp;&nbsp;";
                      str += "<span class='badge bg-gradient-primary'>Current Version : 45</span></td></tr>";
                      str += "<tr><th>PACKAGES</th><td><button class='btn btn-success btn-small' id='view_" + item['code'] + "' ";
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
            url: "{{url('aspirant/digital/user/get-plan-detail')}}",
            type: "POST",
            dataType: "json",
            data: {"user_code": uCode, "_token": "{{ csrf_token() }}"},
            success: function(response){
              $( "#accordion" ).accordion();
                if(response.Status){
                      var str  = "";
                      var hdr  = "";
                      var j = 1;
                      
                      for(var i = 0; i < response.Data.plans.length; i++)
                      {
                          var item = response.Data.plans[i];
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
                          str += "</tr>";
                      }

                      hdr += "<tr><th>No</th><th>Plan Code</th>";
                      hdr += "<th>Plan Name</th><th>Register No</th><th>Registered Date</th>";
                      hdr += "<th>End Date</th><th>Status</th></tr>";
                      $('#tbl_head_plan').html(hdr);
                      $('#tbl_body_plan').html(str);
                      $('#plans').html("<h3>Plans</h3>");


                      //examresult

                      var resStr = "";
                      var reshdr  = "";
                      var j = 1;
                      for (var i = 0; i < response.Data.result.length; i++)
                      {
                         var result = response.Data.result[i];
                         resStr += "<tr>";
                         resStr += "<td text-align-center>" + (j++) + "</td>";
                         resStr += "<td text-align-center>" + result['examDate'] + "</td>";
                         resStr += "<td text-align-center>" + result['correctAnswer'] + "</td>";
                         resStr += "<td text-align-center>" + result['wrongAnswer'] + "</td>";
                         resStr += "<td text-align-center>" + result['notAnswer'] + "</td>";
                         resStr += "<td text-align-center>" + result['timeTaken'] + "</td>";
                         resStr += "</tr>";
                      }

                      reshdr += "<tr><th>No</th><th>Exam Date</th>";
                      reshdr += "<th>Correct Answer</th><th>Wrong Answer</th><th>Not Answer</th>";
                      reshdr += "<th>Time Taken</th> </tr> <hr>"

                     $('#tbl_head_res').html(reshdr);
                     $('#tbl_body_res').html(resStr); 
                     $('#results').html("<h3>Results</h3>");
                       // Process logs
                      var logStr = "";
                      var loghdr  = "";
                      var k = 1;
                      for (var i = 0; i < response.Data.logs.length; i++)
                      {
                         var logItem = response.Data.logs[i];
                         logStr += "<tr>";
                         logStr += "<td>" + (k++) + "</td>";
                         logStr += "<td>" + logItem['logType'] + "</td>";
                         logStr += "<td>" + logItem['logData'] + "</td>";
                         logStr += "<td>" + logItem['createdAt'] + "</td>";
                         logStr += "<td>" + logItem['updatedAt'] + "</td>";
                         logStr += "</tr>";
                      }

                      loghdr += "<tr><th>No</th><th>Log Type</th>";
                      loghdr += "<th>Log Data</th><th>created At</th><th>updated At</th></tr>";
                      
                     $('#tbl_head_log').html(loghdr);
                     $('#tbl_body_log').html(logStr); 
                     $('#logs').html("<h3>Logs</h3>");
                      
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
  
  
}); 
</script>
@stop