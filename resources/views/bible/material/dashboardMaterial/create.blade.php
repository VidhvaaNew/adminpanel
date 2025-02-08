@extends('layouts.bible')
@section('styles')

<style>
/* General Styles */

.upload-container {background: #fff;padding: 20px;border-radius: 8px;box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);text-align: center;width: 350px;}

.upload-container h3 {color: #333;margin-bottom: 20px;}

.file-input-container {position: relative;width: 100%;height: 180px;border: 2px dashed #007bff;border-radius: 8px;display: flex;justify-content: center;align-items: center;cursor: pointer;transition: all 0.3s ease;}

.file-input-container:hover {background-color: #f1f1f1;}

.file-input-container input[type="file"] {display: none;}

.file-input-container i {font-size: 50px;color: #007bff;}

.file-input-container span {font-size: 16px;color: #555;}

.image-preview-container {margin-top: 20px;display: none;border-radius: 8px;overflow: hidden;width: 100%;height: 200px;background-color: #f1f1f1;}

.image-preview-container img {width: 100%;height: 100%;object-fit: cover;}

.upload-btn {margin-top: 20px;padding: 10px 20px;background-color: #007bff;color: #fff;border: none;border-radius: 5px;cursor: pointer;font-size: 16px;transition: background-color 0.3s ease;}

.upload-btn:hover {background-color: #0056b3;}

.error-message {color: red;font-size: 14px;margin-top: 10px;}

</style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a>
        </li>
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
                        <h6 class="mb-0">Store Dashboard Buttons</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a class="btn btn-outline-primary btn-sm mb-0"
                            href="{{url('bible/dashboard/material')}}">Back</a>
                    </div>
                </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <form role="form" id="gn_form" method="POST" action="{{url('bible/dashboard/material/storeUpdate')}}" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                    <input type="hidden" name="editId" value ="{{@$edit->id}}" />

                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-4 col-lg-3">
                            <label>Title</label>
                            <div class="mb-3">
                                <input type="text" class="form-control" id="title" name="title" value = "{{@$edit->title}}" required />
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3">
                            <label>Select Category</label>
                            <div class="mb-3">
                                <select class="form-control" id="ct_code" name="ct_code" required>
                                    <option value="" selected disabled>Select Category</option>
                                    @foreach($category as $cat)
                                    <option value="{{$cat->ct_code}}"{{ (@$edit->ct_code) == $cat->ct_code ? 'selected' : '' }}>{{$cat->ct_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3">
                            <label>Languages</label>
                            <div class="mb-3">
                                <select class="form-control" id="ln_code" name="ln_code" required>
                                    <option value="" selected disabled> Select Language</option>
                                    <option value="ta" {{ (@$edit->lang) == 'ta' ? 'selected' : '' }}>Tamil - தமிழ்</option>
                                    <option value="en" {{ (@$edit->lang) == 'en' ? 'selected' : '' }}>English</option>
                                    <option value="ma" {{ (@$edit->lang) == 'ma' ? 'selected' : '' }}>Malayalam - മലയാളം</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3">
                            <label>Button Type</label>
                            <div class="mb-3">
                                <select class="form-control" id="button_type" name="button_type" disabled>
                                    <option value="" selected disabled> Select Type</option>
                                    <option value="1" {{ (@$edit->button_type) == '1' ? 'selected' : '' }}>Buttons</option>
                                    <option value="2" {{ (@$edit->button_type) == '2' ? 'selected' : '' }}>Header Images</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-12 col-sm-12 col-md-4 col-lg-3">
                            <label>Background Color</label>
                            <div class="mb-3">
                                <input type="text" class="form-control" id="back_color" name="back_color" value = "{{@$edit->back_color}}" required />
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-md-4 col-lg-3">
                            <label>Text Color</label>
                            <div class="mb-3">
                                <input type="text" class="form-control" id="text_color" name="text_color" value = "{{@$edit->text_color}}" required />
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-md-4 col-lg-3">
                            <label>Button Order</label>
                            <div class="mb-3">
                                <input type="text" class="form-control" id="button_order" name="button_order" value = "{{@$edit->button_order}}" required />
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3">
                            <label>Status <span style="color:#DC7633"> </span></label>
                            <div class="mb-3">
                                <select class="form-control" id="status" name="status" required>
                                    <option value="" selected disabled> Select Status</option>
                                    <option value='0' {{ (@$edit->show_status) == '0' ? 'selected' : '' }}>Hide</option>
                                    <option value='1' {{ (@$edit->show_status) == '1' ? 'selected' : '' }}>Show</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <label>Upload Your Image</label>
                        <div class="file-input-container" onclick="document.getElementById('fileInput').click()">
                            <input type="file" id="fileInput" name="image" accept="image/*" onchange="previewImage(event)">
                            <i class="fa fa-upload"></i>
                            <span>Click to select or drag an image</span>
                        </div>
                        <div class="image-preview-container" id="imagePreview">
                            <img id="previewImage" src="{{@$edit->image_url}}" alt="Image Preview" >
                        </div>
                    </div>

                    <hr>
                    <div class="row">
                        <div class="col-6">
                            <button type="submit"
                                class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


@stop
@section('scripts')
<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"
    integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script
    src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js">
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css"
    integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js"
    integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


<?php
if(session()->has('Resultpassword'))
  {
      $result  = session('Result');
      $status  = $result['Status'];
      $message = $result['Message'];
      if($status)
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
      session()->forget('result');

    }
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
      session()->forget('result');
  }
?>
<script>
$(document).ready(function() {
    $('#user_date').datetimepicker({
        format: 'YYYY-MM-DD'
    });
    CKEDITOR.replace('news_content', {
        height: "300px",


    });

});

$(document).ready(function() {
    // Trigger file input when clicking the container
    $('#fileInputContainer').click(function() {
        $('#fileInput').click();
    });

    // Handle file selection and image preview
    $('#fileInput').change(function(event) {
        var file = event.target.files[0];
        var imagePreviewContainer = $('#imagePreview');
        var previewImage = $('#previewImage');

        // Clear previous errors
        imagePreviewContainer.hide();

        // Validate file type
        if (file && file.type.startsWith('image/')) {
            var reader = new FileReader();
            reader.onload = function(e) {
                previewImage.attr('src', e.target.result);
                imagePreviewContainer.show();
            }
            reader.readAsDataURL(file);
        } else {
            alert('Please select a valid image file.');
        }
    });
});
</script>

@stop