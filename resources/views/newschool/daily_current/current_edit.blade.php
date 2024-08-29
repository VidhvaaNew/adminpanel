@extends('layouts.school_new')
@section('styles')
    <style type = "text/css">
        table, th, td {font-size:13px;}
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Current Affairs</h6>
</nav>
@stop
@section('content')

    <!-- Your code here-->
    <div class="card mb-4">
        <div class="card-header pb-0">
          <div class="row">
            <div class="col-6 d-flex align-items-center">
              <h6 class="mb-0">Current Affairs Edit</h6>
            </div>
          
            <div class="col-6 text-end">
              <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/daily/current/view/one')}}">View</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
            </div>
          </div>

          <br>

        <?php
            $curContent  = "-";
            $curDate     = "-";
            $catCode     = "-";
            $lngCode     = "-";
            $imgUrl      = "-";
            $morCode     = "-";
            $morContent  = "-";
            if($current){
                $curContent  = $current->cur_content;
                $curDate     = $current->cur_date;
                $catCode     = $current->cat_code;
                $lngCode     = $current->ln_code;
                $imgUrl      = $current->cur_image_url;
            }

            if(!empty($currentMore))
            {
                $morCode     = $currentMore->more_code;
                $morContent  = $currentMore->more_content;
            }
        ?>

         
        </div>
        <div class="card-body px-4 pt-2 pb-2">
          <!-- Add your data --> 
               <form id="id_mat_form" class="user" action="{{url('school-v2/daily/current/update')}}" method="post" enctype="multipart/form-data">
                <input type="hidden" name="_token"   value="{{ csrf_token() }}">
                <input type="hidden" name="cur_code" value="{{ $curCode }}">
                <input type="hidden" name="more_code" value="{{ $morCode }}">
                <input type="hidden" name="old_img_url" value="{{ $imgUrl }}">
            
            
               
                
                <div class="form-group row">
                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Category</label>
                    <select class="form-control " id="cat_code" name="cat_code" >
                        <?php
                            foreach($category as $ca) {
                                if($ca->cat_code == $catCode){
                                    echo "<option value ='".$ca->cat_code."' selected>".$ca->cat_name_tamil."-".$ca->cat_name."</option>";
                                }
                                else {
                                    echo "<option value ='".$ca->cat_code."'>".$ca->cat_name_tamil."-".$ca->cat_name."</option>";
                                }
                                
                            }
                        ?>
                    </select>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Language</label>
                    <select class="form-control " id="ln_code" name="ln_code" >
                        <?php
                            if($lngCode == "LN01") {
                                echo "<option value = 'LN01' selected>Tamil</option>";
                            }
                            else {
                                echo "<option value = 'LN01'>Tamil</option>";
                            }

                            if($lngCode == "LN02") {
                                echo "<option value = 'LN02' selected>English</option>";
                            }
                            else {
                                echo "<option value = 'LN02'>English</option>";
                            }
                        ?>
                    </select>
                  </div>

                  <div class="col-sm-3 mb-3 mb-sm-0">
                    <label for = "cat_name">Date</label>
                    <input type="text" class="form-control form-control-user" id="cur_date" name="cur_date" value = "{{$curDate}}">
                  </div>


                </div>

               

                <div class="form-group row">
                    <div class="col-sm-12 mb-3 mb-sm-0">
                        <label for = "dy_question" style = "margin-bottom:2px;margin-left:5px;font-sze:12px;color:black;">Content</label>
                        <textarea class="form-control form-control-user" id="cur_content" name="cur_content" placeholder="" rows="5" tabindex="3">{!! $curContent !!}</textarea>
                    </div>
                </div>

                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                     <label for = "cat_name">Upload Image</label>
                    <input type="file" class="form-control form-control-user" id="image_url" name="image_url" placeholder="https://">
                  </div>
                  <div class="col-sm-6 mb-3 mb-sm-0">
                        <img src='{{$imgUrl}}' style = 'width:300px;height:auto' class='img-fluid' />
                  </div>
                </div>

                <div class="form-group row">
                    <div class="col-sm-12 mb-3 mb-sm-0">
                        <label for = "dy_question" style = "margin-bottom:2px;margin-left:5px;font-sze:12px;color:black;">More Content</label>
                        <textarea class="form-control form-control-user" id="more_content" name="more_content" placeholder="" rows="5" tabindex="3">
                            {!! $morContent !!}
                        </textarea>
                    </div>
                </div>
                
                
               

                 <hr>
                <div class="form-group row" style = "margin-bottom:6px;">
                  <div class="col-sm-12 col-xl-4 col-md-4 mb-3 mb-sm-0">
                      <a href="#" class="btn btn-primary btn-user btn-block" id = "btn_submit">
                        Update Current Affair
                        </a>
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                    
                  </div>
                  <div class="col-sm-12 col-xl-4 col-md-4">
                       
                  </div>
                </div>


                
              </form>
           
           <!-- End Form -->
            
        </div>
        </div>
    </div>

@section('scripts')
<script src="https://cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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
    $('#cur_date').datetimepicker({
            format: 'YYYY-MM-DD'
    });

    CKEDITOR.replace( 'cur_content', {
       allowedContent: true,
       height:"100px"
    });

    CKEDITOR.replace( 'more_content', {
       allowedContent: true,
       height:"300px"
    });


    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        var z =[];
        z = checkData();
        
        if(z[0] == 0)
        {
            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Daily Current Affairs ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
                        $('#id_mat_form').submit();
             
                    }, true],
                    ['<button>NO</button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
             
                    }],
                ],
                onClosing: function(instance, toast, closedBy){
                    console.info('Closing | closedBy: ' + closedBy);
                },
                onClosed: function(instance, toast, closedBy){
                    console.info('Closed | closedBy: ' + closedBy);
                }
            });

            
        }
        else 
        {
            iziToast.error({
                    title: 'Error!',
                    position: 'center',
                    message: z[1],
                });
        }
        
        
        
        
    });
        
    function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
        
        if($("#cur_date").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Date";
        }
        
        if($('option:selected', "#ln_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Language";
        }

        if($('option:selected', "#cat_code").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Select Cateogry";
        }

        if(CKEDITOR.instances['cur_content'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Current Affair Content";
        }

        if(CKEDITOR.instances['more_content'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Current Affair More Content";
        }
        
        return z;
    }
 });
</script>
@stop
@stop