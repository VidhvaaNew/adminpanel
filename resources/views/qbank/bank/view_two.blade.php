@extends('layouts.qbank')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Chapter Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">View</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('qbank/bank/entry')}}">Add New Code</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('qbank/bank/view/one')}}">Back</a>
                </div>
              </div>

              <br>

             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Title</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Subject</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Comment</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Status</th>
                      <th class="text-secondary opacity-7">Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($bankDetail as $bk)
                        <?php 
                          $sbName = (array_key_exists($bk->subject_code, $subDetail)) ? $subDetail[$bk->subject_code] : "-";
                          $chName = "";
                          $ch2    = explode("-", $bk->ch_code);

                          if(sizeof($ch2) > 0){
                            foreach($ch2 as $ch){
                              $temp    = (array_key_exists($ch, $chDetail)) ? $chDetail[$ch] : "-";
                              if($temp != "-"){
                                $chName .= $ch ."-". $temp ."<br>";
                              }
                            }
                          }


                        ?>
                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $bk->bank_code }}</td>
                            <td>{{ $bk->bank_title }}</td>
                            <td><b>Subject</b> : {{ $sbName }} <br>
                              <b>Language :</b>{{ $bk->ln_code === "LN01" ? "TAMIL" : "ENGLISH" }}<br>
                              <b>Chapters :</b><br>
                              {!! $chName !!}</td>
                           
                            <td>{{ $bk->bank_comment }}</td>
                            <td>{{ $bk->bank_status === "1" ? "ACTIVE" : "INACTIVE" }}</td>
                            <td>
                                <button class='btn btn-sm btn-outline-success' id='edit_{{base64_encode($bk->bank_code)}}'>
                                    <i class="fa-regular fa-pen-to-square" style="font-size: 20px;"></i>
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
<script>
$(document).ready(function() 
{
  $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/qbank/bank/edit/" + code;
        }
        
    });
}); 
</script>
@stop