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
  @foreach($categories as $current)
              @endforeach
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Daily Quote's Edit</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('bible/material/dailyquote')}}">View</a>
                   <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('bible/material/dailyquote/entry')}}">New Entry</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" id = "gn_form" method = "POST" action = "{{url('bible/material/dailyquote/update',$current->id)}}" enctype="multipart/form-data">
                <input type="hidden" name="_token"  value="{{ csrf_token() }}" />
               
                <div class="row">
                    <div class="col-12 col-sm-12 col-md-4 col-lg-3">
                        <label>Date</label>
                        <div class="mb-3">
                          <input type = "text" class="form-control" value="{{$current->img_date }}" id= "user_date" name = "user_date" required />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3"
                        <label>Languages</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code" required>
                            <?php
                                    
                                    if($current->ln_type == "ta") {
                                      $val="Tamil - தமிழ்";

                                    } else if($current->ln_type == "ma"){
                                       $val="Malayalam - മലയാളം";

                                    }else{
                                       $val="English";


                                    }?>
                              <option value="{{$current->ln_type}}" selected > {{$val}}</option>
                              <option value="ta">Tamil - தமிழ்</option>
                              <option value="en">English</option>
                               <option value="ma">Malayalam - മലയാളം</option>
                          </select>
                        </div>
                    </div>
                    
                </div>

                <div class="row">
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-8">
                        <label>Image  <span style="color:#DC7633"></span></label>
                        <div class="mb-3">
                          <div class="mb-3">
                            <input type="file" class="form-control " id="image_url" name="image_url" >
                          </div>
                        </div>
                    </div>
                </div>
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-6">
                      <img src="{{$current->img_url }}" alt="Image" style="height: 150px; width: 150px; vertical-align: middle;">
                    </div>
                </div>

              
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-5">
                      <label>IOS Content</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ios_content" name = "ios_content">{{$current->ios_content}}</textarea>  
                      </div>
                  </div>
                  <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-5">
                      <label>Android Content</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "android_content" name = "android_content">{{$current->android_content}}</textarea>  
                      </div>
                  </div>
                </div>
                <div class="row">
                    <div class="col-12 col-sm-12 col-xs-12 col-md-4 col-lg-3">
                        <label>Status <span style="color:#DC7633"> </span></label>
                        <div class="mb-3">
                          <select class="form-control" id= "status" name = "status" required>
                             <?php 
                                $status=($current->img_status== 0) ? 'In Active' : 'Active'; ?>
                                  <option value="{{$current->img_status}}" selected > {{$status}}</option>
                              <option value = '1'>Active</option>
                              <option value = '0'>In Active</option>
                          </select>
                        </div>
                    </div>
                  
                
                    <div class="col-12 col-sm-12 col-xs-12 col-md-8 col-lg-3">
                        <label>Password</label>
                        <div class="mb-3">
                          <input type = "password" class="form-control" id= "password" name = "password" required>
                        </div>
                    </div>
                </div>
                
                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js" integrity="sha512-qTXRIMyZIFb8iQcfjXWCO8+M5Tbc38Qi5WzdPOYZHIlZpzBHG3L3by84BBBOiRGiEb7KKtAOAs5qYdUiZiQNNQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/js/bootstrap-datetimepicker.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>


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
$(document).ready(function() 
{
    $('#user_date').datetimepicker({
        format: 'YYYY-MM-DD'
  });
    /*CKEDITOR.replace( 'ios_content',{
      height:"100px",
       
      
    });
    CKEDITOR.replace('android_content',{
      height:"100px",
       
    });*/
  }); 
</script>
@stop