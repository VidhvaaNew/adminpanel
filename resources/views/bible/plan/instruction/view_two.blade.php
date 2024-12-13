@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">The Messenger</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Exam Instruction Details</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">View Instruction</h6>
                </div>
                
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/instr/add')}}">Add New Instruction</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/plan/instr/view/one')}}">Back</a>
                </div>
              </div>

              <br>

              <div class="row">
                <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
                  <label style="font-size: 18px;"> Plan Code : {{$planCode}} </label> <br>
                  <label style="font-size: 18px;"> Language Code : {{$lnCode}} </label> <br>
                  <label style="font-size: 18px;"> Exam Type : {{$exType}} </label> 
                </div>
                <div class="col-6 text-end">
                  <input type = "hidden" id = "plan_code" name = "plan_code" value = "{{$planCode}}" />
                  <input type = "hidden" id = "ln_code" name = "ln_code" value = "{{$lnCode}}" />
                  <input type = "hidden" id = "ex_type" name = "ex_type" value = "{{$exType}}" />
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <table class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Language</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Instruction</th>
                      <th class="text-secondary opacity-7"></th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($insDetail as $ins)
                        <tr>
                            <td>{{ $j }}</td>
                            <td>
                              @if($ins->ln_code =="LN01")
                                  <b>TAMIL</b>
                              @elseif($ins->ln_code =="LN02")
                                  <b>ENGLISH</b>
                              @elseif($ins->ln_code =="LN03")
                                  <b>MALAYALAM</b>
                              @endif
                            </td>
                            <td>{!! $ins->plan_instruction !!}<br>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id="edit_{{$ins->id}}">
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
        var gid = this.id;
        var nid = gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            var ctCode = $('#plan_code').val();
            var exCode = $('#ln_code').val();
            var exType = $('#ex_type').val();
            window.location.href = "<?php echo url('/'); ?>/bible/plan/instr/edit/" + ctCode + "/" + exCode + "/" + exType + "/" +code;
        }
    });
}); 
</script>
@stop