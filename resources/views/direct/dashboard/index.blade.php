@extends('layouts.direct')
@section('styles')  
     <meta http-equiv="refresh" content="35" />
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant-Direct</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Dashboard</h6>
</nav>
@stop
@section('content')
<div class="container-fluid py-1">
<div class="row">
    <!-- first column -->
    <div class="col-lg-9 mb-md-0 mb-4">
      <div class="row mt-1">
        <div class="col-lg-5 mb-lg-0 mb-2">
          <div class="card z-index-2">
            <div class="card-body p-3">
              <div class="bg-gradient-dark border-radius-lg py-3 pe-1 mb-1">
                <div class="chart">
                  <canvas id="chart-bars" class="chart-canvas" height="170"></canvas>
                </div>
              </div>
              
            </div>
          </div>
        </div>
        <div class="col-lg-7">
          <div class="card z-index-2">
            <div class="card-header pb-0">
              
            </div>
            <div class="card-body p-1">
              <div class="chart">
               
              </div>
            </div>
          </div>
        </div>

       
      </div>

      <!----  2.1-->
      <div class="row my-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
          <div class="card">
            
            
          </div>
        </div>
       
      </div>
    </div>

      <!----  2-->
      <div class="row my-4">
        <div class="col-lg-12 col-md-6 mb-md-0 mb-4">
          <div class="card">
            <div class="card-header " style="padding-top:2px !important; padding-left: 15px !important; padding-right: 15px !important;padding-bottom: 4px !important;">
             
            </div>
            <div class="card-body px-0" style="padding-top:4px !important; padding-bottom:4px !important;">
             
            </div>
          </div>
        </div>
       
      </div>

      <!-- 3 -->
      <div class="row">
           <div class="col-lg-12">
          <div class="card z-index-2">
            <div class="card-header " style="padding-left: 15px !important; padding-right:15px !important; padding-bottom: 4px !important; padding-top:4px !important">
            
              
            </div>
            <div class="card-body p-1">
              
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- second column -->
    <div class="col-lg-3 mb-md-0 mb-4">
        <
    </div>
</div>


      
      
  <footer class="footer pt-3  ">
    <div class="container-fluid">
      <div class="row align-items-center justify-content-lg-between">
        <div class="col-lg-6 mb-lg-0 mb-4">
          <div class="copyright text-center text-sm text-muted text-lg-start">
            © <script>
              document.write(new Date().getFullYear())
            </script>,
            Vidhva
          </div>
        </div>
        <div class="col-lg-6">
          <ul class="nav nav-footer justify-content-center justify-content-lg-end">
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">Home</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">About Us</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link text-muted" target="_blank">privacy policy</a>
            </li>
            <li class="nav-item">
              <a href="https://vidhvaa.com" class="nav-link pe-0 text-muted" target="_blank">Terms and Conditions</a>
            </li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
</div>

<div class="modal fade" id="modal-default" tabindex="-1" role="dialog" aria-labelledby="modal-default" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document"  style="width:1250px !important;">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title" id="modal-title-default">Image </h6>
        <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
          <iframe id="iframeModalWindow" height="900px" width="900px" src="" name="iframe_modal"></iframe>
      </div>
    </div>
  </div>
</div>


@stop
@section('scripts')
<script>
   $(document).ready(function() 
   {
      
     

   });
</script>

@stop