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
    <div class="col-sm-12 col-xs-12 col-md-12 col-lg-12 ">
        <div class="table-responsive">
            <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>Coupon Code</th>
                        <th>Name</th>
                        <th>Mobile</th>
                    </tr>
                </thead>
                <tbody id="tbl_body">
                    <!-- Data will be dynamically inserted here -->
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
 <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC' crossorigin='anonymous'>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js' integrity='sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM' crossorigin='anonymous'></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
<script>
$(document).ready(function() {
    // When the button with id 'getDetail' is clicked
    $("#getDetail").click(function(e){
        e.preventDefault();

        var uMob = $("#user_mobile").val();  // Get the mobile number
        var uPwd = $("#user_pwd").val();     // Get the password

        // Check if mobile number is empty
        if(uMob == "") {
            iziToast.error({
                title: 'Error',
                balloon: true,
                position: 'center',
                message: "Mobile No is empty.."
            });
            return false;
        }

        // Check if password is empty
        if(uPwd == "") {
            iziToast.error({
                title: 'Error',
                balloon: true,
                position: 'center',
                message: "Password is empty.."
            });
            return false;
        }

        // Make an AJAX request to fetch coupon data
        $.ajax({
            url: "{{url('aspirant/digital/coupon/get-coupon')}}", // Your API URL
            type: "POST",
            dataType: "json",
            data: {
                "user_mobile": uMob,
                "user_pwd": uPwd,
                "_token": "{{ csrf_token() }}" // CSRF token for security
            },
            success: function(response) {
                // Clear the table body before adding new rows
                $('#tbl_body').empty();

                // Check if the response is successful and contains data
                if (response.Status) {
                    var item = response.Data;  // Access the single object in response.Data

                    // Create a new row with the data
                    var row = '<tr>';
                    row += '<td>' + item.Ccode + '</td>'; // Coupon Code
                    row += '<td>' + item.name + '</td>';  // Name
                    row += '<td>' + item.mobile + '</td>'; // Mobile
                    row += '</tr>';

                    // Append the row to the table body
                    $('#tbl_body').append(row);
                } else {
                    // Handle failure message
                    iziToast.error({
                        title: 'Error!',
                        position: 'center',
                        message: response.Message
                    });
                }
            },
            error: function(error) {
                console.log("Error:");
                console.log(error);
            }
        });
    });
}); 
</script>
