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
      <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
          <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
              <tbody id = "tbl_body">
               
              </tbody>
            </table>
          </div>
      </div>

      <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12">
          <div class="table-responsive">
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

<!-------------------------------- MODAL FOR DEMO WANT TO CHECK ------------------------------------------>

<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
  Launch demo modal
</button>



<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        ...
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div> -->
@stop



@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<link href="{{asset('assets/css/jquery-ui.css')}}" rel="stylesheet" />
 <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js' integrity='sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM' crossorigin='anonymous'></script>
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
                      str += "<tr><th>USERCOUPON</th><td>" + item['couponCode'] + "</td></tr>";
                      str += "<tr><th>ANDROID VERSION</th><td>" + item['ver'] + "&nbsp;&nbsp;&nbsp;";
                      str += "<span class='badge bg-gradient-primary'>Current Version : 45</span></td></tr>";
                      str += "<tr><th>PACKAGES</th><td><button class='btn btn-success btn-small' id='view_" + item['code'] + "' ";
                      str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                      str += "</tr>";
                      $('#tbl_body').html(str);
                       // Show the modal
                      $('#exampleModal').modal('show');
                      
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
           
                if(response.Status){
                      var str  = "";
                      var hdr  = "";
                      var j = 1;
                      
                      for(var i = 0; i < response.Data.plans.length; i++)
                      {
                          var item = response.Data.plans[i];
                          var userCode = response.Data.userCode;
                          var stat = "EXPIRED";
                          if(item['plStatus'] == "1"){
                              stat = "LIVE";
                          }
                          var paymentType = "APP"
                          if(item['expDate'].includes("00:00:00.000")) { // Adjust this condition based on your requirements
                              paymentType = "Website Payment";
                          }

                          str += "<tr>";
                          str += "<td>" + (j++) + "</td>";
                          str += "<td>" + item['pCode'] + "</td>";
                          str += "<td>" + item['pName'] + "</td>";
                          str += "<td>" + item['regNo'] + "</td>";
                          str += "<td style='text-align: center;'>" + paymentType + "</td>";
                          str += "<td>" + item['rgDate'] + "</td>";
                          str += "<td>" + item['expDate'] + "</td>";
                          str += "<td>" +  stat + "</td>";
                          str += "<td><button class='btn btn-success btn-small to_show_result' data-id="+userCode+" id="+item['pCode']+" ";
                          str += "style = 'padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                          str += "</tr>";
                      }

                      hdr += "<tr><th>No</th><th>Plan Code</th>";
                      hdr += "<th>Plan Name</th><th>Register No</th><th>paymentType</th><th>Registered Date</th>";
                      hdr += "<th>End Date</th><th>Status</th><th>Action</th></tr>";
                      $('#tbl_head_plan').html(hdr);
                      $('#tbl_body_plan').html(str);
                      $('#plans').html("<h3 style='background-color: #dda4db; text-align:-webkit-center;'>Plans</h3>");  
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
  
  
// Fetch results when a button is clicked
$('#tbl_body_plan').on('click', 'button.to_show_result', function() {
    var userCode = $(this).attr('data-id');
    var planCode = this.id; // Get the plan code from the button ID

    $.ajax({
        url: "{{url('aspirant/digital/user/get-result')}}",
        type: "POST",
        dataType: "json",
        data: {
            "plan_code": planCode,
            "user_code": userCode,
            "_token": "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.Status) {
                var resStr = "";
                var reshdr = "";
                var userCode = response.Data.userCode;

                // Build the results table
                for (var i = 0; i < response.Data.result.length; i++) {
                    var result = response.Data.result[i];
                    resStr += "<tr>";
                    resStr += "<td style='text-align:center;'>" + (i + 1) + "</td>";
                    resStr += "<td style='text-align:center;'>" + result['examDate'] + "</td>";
                    resStr += "<td style='text-align:center;'>" + result['correctAnswer'] + "</td>";
                    resStr += "<td style='text-align:center;'>" + result['wrongAnswer'] + "</td>";
                    resStr += "<td style='text-align:center;'>" + result['notAnswer'] + "</td>";
                    resStr += "<td style='text-align:center;'>" + result['timeTaken'] + "</td>";
                    resStr += "<td><button class='btn btn-success btn-small to_show_log' data-id='" + result['examDate'] + "' id='" + userCode + "' style='padding:3px 8px !important; margin-bottom:2px !important;'>VIEW</button></td>";
                    resStr += "</tr>";
                }

                reshdr += "<tr><th>No</th><th>Exam Date</th><th>Correct Answer</th><th>Wrong Answer</th><th>Not Answer</th><th>Time Taken</th><th>Action</th></tr>";
                $('#tbl_head_res').html(reshdr);
                $('#tbl_body_res').html(resStr); 
                $('#results').html("<h3 style='background-color: #dda4db; text-align:-webkit-center;'>Results</h3>");
                
                return false;
            }

            iziToast.error({ title: 'Error!', position: 'center', message: response.Message });
        },
        error: function(error) {
            console.log("Error:", error);
        }
    });
});

// Fetch logs when the log button is clicked
$('#tbl_body_res').on('click', 'button.to_show_log', function() {
    var date = $(this).attr('data-id'); // Get the exam date
    var userCode = this.id; // Get the user code

    $.ajax({
        url: "{{url('aspirant/digital/user/get-log')}}",
        type: "POST",
        dataType: "json",
        data: {
            "date": date, // Ensure planCode is accessible here
            "user_code": userCode,
            "_token": "{{ csrf_token() }}"
        },
        success: function(response) {
            if (response.Status) {
                var logStr = "";
                var loghdr = "";
                var k = 1;
                // console.log(response.Data.logs.length);
                // Build the logs table
                for (var i = 0; i < response.Data.logs.length; i++) {
                    var logItem = response.Data.logs[i];
                    logStr += "<tr>";
                    logStr += "<td>" + (k++) + "</td>";
                    logStr += "<td>" + logItem['log_type'] + "</td>";
                    logStr += "<td>" + logItem['log_data'] + "</td>";
                    logStr += "<td>" + logItem['created_at'] + "</td>";
                    logStr += "<td>" + logItem['updated_at'] + "</td>";
                    logStr += "</tr>";
                }

                loghdr += "<tr><th>No</th><th>Log Type</th><th>Log Data</th><th>Created At</th><th>Updated At</th></tr>";
                $('#tbl_head_log').html(loghdr);
                $('#tbl_body_log').html(logStr); 
                $('#logs').html("<h3 style='background-color: #dda4db; text-align:-webkit-center;'>Logs</h3>");
                
                return false;
            }

            iziToast.error({ title: 'Error!', position: 'center', message: response.Message });
        },
        error: function(error) {
            console.log("Error:", error);
        }
    });
});


 
}); 
</script>