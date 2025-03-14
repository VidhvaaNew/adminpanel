<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.css" integrity="sha512-DIW4FkYTOxjCqRt7oS9BFO+nVOwDL4bzukDyDtMO7crjUZhwpyrWBFroq+IqRe6VnJkTpRAS6nhDvf0w+wHmxg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Vidhvaa -User Details</title>
  </head>
  <body>


    <div class="container">
      <center>
          <h3>User Details</h3>
      </center>
      <br>
      <div class="mb-3">
        <label for="exampleFormControlInput1" class="form-label">Mobile Number</label>
        <input type="number" class="form-control" placeholder="98xxx xxxxxx" id= "user_mobile" name ="user_mobile" style="font-size: 34px !important;">
      </div>
      
      <div class="col-auto">
        <button id = "getDetail" class="btn btn-primary mb-3">Submit</button>
      </div>

      <br>
      <div class="row">
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <h3 id="uname"><b>User Name : </b></h3><br>
        </div>
        <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <h3 id="mpin"><b>User Mpin : </b></h3><br>
        </div>
         <div class="col-12 col-sm-12 col-md-4 col-lg-4">
            <h3 id="reg_no"><b>User Register No : </b></h3>
        </div>
      </div>

          
          

      <br>
    <div class="row">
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
            </div>
        </div>
      </div>

    </div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.js" integrity="sha512-OmBbzhZ6lgh87tQFDVBHtwfi6MS9raGmNvUNTjDIBb/cgv707v9OuBVpsN6tVVTLOehRFns+o14Nd0/If0lE/A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
$(document).ready(function() 
{
  
  $("#getDetail").click(function(e){
      e.preventDefault();

      var uMob = $("#user_mobile").val();
      

      if(uMob == ""){
        iziToast.error({ title: 'Error', balloon:true,  position: 'center', message: "Mobile No is empty.."  });
        return false;
      }

     

      $.ajax({
            url: "{{url('aspirant/log-user-view-data')}}",
            type: "POST",
            dataType: "json",
            data: {"user_mobile": uMob,  "_token": "{{ csrf_token() }}"},
            success: function(response){
             
              if(response.Status)
              {
                      var str  = "";
                      var hdr  = "";
                      var j = 1;
                      
                      $('#mpin').html("<b>User Mpin : </b>" + response.userMpin);
                      $('#uname').html("<b>User Name : </b>" + response.userName);
                      $('#reg_no').html("<b>User RegNo : </b>" + response.userRegNo);

                      for(var i = 0; i < response.Data.length; i++)
                      {
                          var item = response.Data[i];
                          var createdAt = new Date(item['created_at']).toLocaleString('en-US', {
                                          year: 'numeric',
                                          month: 'short',
                                          day: 'numeric',
                                          hour: '2-digit',
                                          minute: '2-digit',
                                          second: '2-digit',
                                          hour12: true // For AM/PM format
                                          });
                      
                          // Convert plan_status to "Active" or "Inactive"
                          var planStatus = item['plan_status'] ? "Active" : "Inactive";
                          str += "<tr>";
                          str += "<td>" + (j++) + "</td>";
                          str += "<td>" + item['log_type'] + "</td>";
                          str += "<td>" + item['log_data'] + "</td>";
                          str += "<td>" + createdAt + "</td>"; // Updated date format
                          str += "</tr>";
                      }

                      hdr += "<tr><th>No</th>";
                      hdr += "<th>Log Type</th><th>Log Data</th><th>Date & Time</th></tr>";
                      $('#tbl_head_plan').html(hdr);
                      $('#tbl_body_plan').html(str);
                      $('#plans').html("<h3 style='background-color: #dda4db; text-align:-webkit-center;'>User Log Details</h3>");  
                      return false;
              }
              else {
                iziToast.error({ title: 'Error!', position: 'center', message: response.Message});
              }
            },
            error: function(error){
                 console.log("Error:");
                 console.log(error);
            }
        });
  });





 
}); 
</script>
  
  </body>
</html>