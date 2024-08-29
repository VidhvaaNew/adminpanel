@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Material</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Book Back Question View</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/material/book/create')}}">Add Material</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/book/view/one')}}">Back</a>
                </div>
              </div>

              <br>

             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Standard</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subject</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Url</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Download Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Lock Status</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($bookBack as $codes)

                        

                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->bk_code }}</td>
                            <td>{{ $codes->st_code }}<br>
                                {{ $codes->st_name}}
                            </td>
                             <td>{{ $codes->ln_code === "LN01" ? "TAMIL" : "ENGLISH" }}</td>
                            <td>{{ $codes->sb_code }}<br>
                                {{ $codes->sb_name}}
                            </td>
                            <td>{{ $codes->sb_order }}</td>
                            <td><div class="text-wrap card1" style="width: 300px;">{{ $codes->bk_material_url }}</div></td>
                            <td>{{ $codes->pdf_download_status === "1" ? "OPEN" : "LOCKED" }}</td>
                            <td>{{ $codes->lock_status === "1" ? "OPEN" : "LOCKED" }}</td>
                            <td>{{ $codes->bk_status === "1" ? "ACTIVE" : "INACTIVE" }}</td>
                            
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='view_{{base64_encode($codes->bk_code)}}'>
                                    <i class="fa fa-eye fa-2x" aria-hidden="true" style="font-size:20px;"></i>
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
 

@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("view_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/aspirant/material/book/view/pdf/" + code;
        }

       
        
    });
}); 
</script>
@stop