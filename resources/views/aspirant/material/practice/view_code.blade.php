@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Practice Exam Codes</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Practice Exam Codes</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('aspirant/practice/code/create')}}">Add Code</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/practice/dashboard')}}">Back</a>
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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Board</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Category</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subject</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Chapter</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($schedules as $codes)

                        @php ($ctName = "-")
                        @php ($exName = "-")

                        @foreach($category as $cat)
                            @if( $cat->ct_code == $codes->ct_code )
                              @php ($ctName = $cat->ct_name)
                            @endif
                        @endforeach

                        @foreach($subCategory as $ex)
                            @if( $ex->ex_code == $codes->ex_code )
                              @php ($exName = $ex->ex_name)
                            @endif
                        @endforeach

                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->pr_code }}</td>
                            <td>{{ $ctName }}</td>
                            <td>{{ $exName }}</td>
                            <td>{{ $codes->exam_name }}</td>
                            <td>{{ $codes->pr_category }}</td>
                            <td>{{ $codes->ln_code }}</td>
                            <td>{{ $codes->sb_code }}</td>
                            <td>{{ $codes->ch_code }}</td>
                            <td>{{ $codes->pr_status === "1" ? "ACTIVE" : "INACTIVE" }}</td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='edit_{{base64_encode($codes->pr_code)}}'>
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
            window.location.href = "<?php echo url('/'); ?>/aspirant/practice/code/edit/" + code;
        }

       
        
    });
}); 
</script>
@stop