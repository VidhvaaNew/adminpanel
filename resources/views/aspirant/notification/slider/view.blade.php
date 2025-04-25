@extends('layouts.aspirant')
@section('styles')  
    <style type="text/css">
      td {font-size: 14px;}
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Slider Details</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Slider Details</h6>
                </div>
                
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/slider/create')}}">Add</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/notification/dashboard')}}">Back</a>
                </div>
              </div>

              <br>

              
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div id = "show_web" style="display: block;">
                <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th> 
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Image</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Action</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Category</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($sliders as $slider)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>{{ $slider->img_code }}</td>
                            <td>{{ $slider->img_name }}</td>
                            <td><img src = "{{ $slider->img_url }}" class="img-fluid" style="height: 100px;width:200px" alt="no Image" /></td>
                            <td>{{ $slider->img_action }}</td>
                            <td>{{ $slider->img_category }}</td>
                            <td>{{ $slider->img_type }}</td>
                            <td>{{ $slider->img_order }}</td>
                            <td>
                              @if($slider->img_status == "1")
                                <i class="fa-solid fa-circle-check text-success text-gradient" style="font-size: 26px"></i>
                              @elseif($slider->img_status == "0")
                                <i class="fa-solid fa-circle-xmark text-danger text-gradient" style="font-size: 26px"></i>
                              @endif
                            </td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='view_{{base64_encode($slider->img_code)}}'>
                                    <i class="fa fa-eye fa-2x" aria-hidden="true"></i>
                                </button>
                            </td>
                        </tr>
                        @php ($j++)
                    @endforeach
                   
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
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
  //alert(detectMob());

  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var plan = $('#plan_code').val();
        var exam = $('#exam_code').val();
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/slider/edit/" + code;
        }
        
    });

    function detectMob() {
      const toMatch = [
          /Android/i,
          /webOS/i,
          /iPhone/i,
          /iPad/i,
          /iPod/i,
          /BlackBerry/i,
          /Windows Phone/i
      ];
      
      return toMatch.some((toMatchItem) => {
          return navigator.userAgent.match(toMatchItem);
      });
    }
}); 
</script>
@stop