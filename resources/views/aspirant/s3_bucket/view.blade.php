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
       <form id="imageUploadForm" enctype="multipart/form-data">
         <div class="row">
             <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                 <label>Image Upload</label>
                 <div class="mb-3">
                   <input type="file" class="form-control" id="images" name="images[]" multiple  style="font-size: 15px;" />
                 </div>
             </div>
             <div class="col-12 col-sm-12 col-md-3 col-lg-3">
                 <label>Password</label>
                 <div class="mb-3">
                   <input type="password" class="form-control" id="user_pwd" name="user_pwd" />
                 </div>
             </div>
             <div class="col-12 col-sm-12 col-md-3 col-lg-3">
               <br>
                <button type="button" class="btn btn-primary font-weight-bold" id="getDetail">Get Details</button>
             </div>
         </div>
       </form>
       <table id="imageTable" >
           <thead>
               <tr>
                   <th>SNo</th>
                   <th>Preview</th>
                   <th>Image URL</th>
               </tr>
           </thead>
           <tbody>
               <!-- Image rows will be appended here -->
           </tbody>
       </table>
    </div>
    <br>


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

 $(document).ready(function() {
     $("#getDetail").click(function() {
         let formData = new FormData();
         let images = $("#images")[0].files;
         let password = $("#user_pwd").val();

         if (images.length === 0) {
             alert("Please select at least one image.");
             return;
         }

         formData.append("user_pwd", password);

         // Append all images
         for (let i = 0; i < images.length; i++) {
             formData.append("images[]", images[i]);  // Laravel expects "images[]"
         }

         $.ajax({
             url:  "{{url('aspirant/digital/imageupload/s3')}}",// Laravel route
             type: "POST",
             data: formData,
             processData: false,
             contentType: false,
             headers: {
                 "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") // CSRF token
             },
             success: function(response) {
                 console.log(response);
                 alert(response.message);
                 if (response.status) {
                            let tableBody = $("#imageTable tbody"); // Get the table body
                            tableBody.empty(); // Clear previous data if needed

                            response.image_urls.forEach(function(url, index) {
                                let row = `<tr>
                                    <td>${index + 1}</td>
                                    <td><img src="${url}" alt="Uploaded Image" width="100"></td>
                                    <td><a href="${url}" target="_blank">${url}</a></td>
                                </tr>`;
                                tableBody.append(row);
                            });

                            alert(response.message); // Show success message
                 }
             },
             error: function(xhr, status, error) {
                 console.error(xhr.responseText);
                 alert("Image upload failed!");
             }
         });
     });
 });


</script>