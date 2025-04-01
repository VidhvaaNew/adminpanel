@extends('layouts.aspirant')
@section('styles')
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
</ol>
<h6 class="font-weight-bolder mb-0">Demo Exam PDF Upload</h6>
</nav>
@stop

@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <!-- Success Toast (Green) -->
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="successToastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>

    <!-- Error Toast (Rose) -->
    <div id="errorToast" class="toast align-items-center text-white bg-rose border-0" role="alert" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="errorToastBody"></div>
            <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Custom CSS for Rose Color -->
<style>
    .bg-rose {
        background-color: #ff4d6d !important; /* Rose color */
        color: white !important;
    }
</style>


  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center">
        <h6 class="mb-0">PDF Upload</h6>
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
               <label>PDF Upload</label>
               <div class="mb-3">
                   <input type="file" class="form-control" id="pdf" name="pdf" accept="application/pdf"/>
               </div>
           </div>
           <div class="col-12 col-sm-12 col-md-3 col-lg-3">
               <label>Image Upload</label>
               <div class="mb-3">
               <input type="file" class="form-control" id="image" name="image" accept="image/png, image/jpeg, image/gif"/>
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
    </div>
    <br>
  </div>

</div>
</div>
</div>

@stop

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js'></script>
<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script src="https://code.jquery.com/ui/1.14.0/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $("#getDetail").click(function() {
        let formData = new FormData();
        let pdfInput = $("#pdf")[0].files;
        let imageInput = document.getElementById("image").files[0];
        let password = $("#user_pwd").val();

        // Validate file selection
        if (pdfInput.length === 0) {
            showToast("errorToast", "Please select a PDF file.");
            return;
        }

        let pdfFile = pdfInput[0];
        let imageFile = imageInput;

        // Validate file type
        if (pdfFile.type !== "application/pdf") {
            showToast("errorToast", "Only PDF files are allowed!");
            return;
        }

        // Validate file size (Limit to 5MB)
        if (pdfFile.size > 12 * 1024 * 1024) {
            showToast("errorToast", "File size should not exceed 5MB.");
            return;
        }

         // Validate file type
         

        if (imageFile && !["image/png", "image/jpeg", "image/gif"].includes(imageFile.type)) {
            showToast("errorToast", "Only image files are allowed!");
            return;
        }


        const maxSize = 12 * 1024 * 1024; // 5MB in bytes

        if (imageFile && imageFile.size > maxSize) {
            showToast("errorToast", "File size should not exceed 5MB.");
            return;
        }

        // Append file and password to FormData
        formData.append("pdf", pdfFile);
        formData.append("image", imageFile);
        formData.append("user_pwd", password);

        $.ajax({
            url: "{{ url('aspirant/digital/pdf/upload/s3') }}", // Laravel route
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") // CSRF token
            },
            success: function(response) {
                if (response.status) {
                    showToast("successToast", response.message || "PDF uploaded successfully!");
                    $("#pdf").val(""); 
                    $("#user_pwd").val("");
                } else {
                    showToast("errorToast", response.message || "Something went wrong.");
                }
            },
            error: function(xhr) {
                showToast("errorToast", "PDF upload failed: " + xhr.responseText);
            }
        });
    });

    // Function to show toast messages
    function showToast(toastId, message) {
        $("#" + toastId + "Body").text(message);
        let toastElement = new bootstrap.Toast(document.getElementById(toastId));
        toastElement.show();
    }
});

</script>
@stop
