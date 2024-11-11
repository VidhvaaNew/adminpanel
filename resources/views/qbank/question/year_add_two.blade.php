@extends('layouts.qbank_hr')
@section('styles')  
    <style type="text/css">
      p { font-size: 14px !important; }
      td { font-size: 14px !important; }
          .card-1 { background:#ffffff;padding: 5px 5px; max-width: 360px; border:0px; border-radius: 20px; margin: 3px auto; }
          .card-2 { background:#ffffff;padding: 5px 5px; max-width: 300px; border:0px; border-radius: 20px; margin: 3px auto; }
          .highlight { font-weight: bold; color: #294; }
          .shadow1 { box-shadow: 0 5px 10px rgba(154,160,185,.05), 0 15px 40px rgba(166,173,201,.2); }
          .shadow2 { box-shadow: 0 7px 30px -10px rgba(150,170,180,0.5); }
         
          
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Question Bank</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Question Detail</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">View Questions</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('qbank/question/year-add/one')}}">Back</a>
                </div>
              </div>

              <br>

             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive p-0">
                <table id="example" class="table table-striped align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">No</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Code</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Question</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Add Year</th>
                      <th class="text-uppercase text-secondary text-md font-weight-bolder">Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($questionDetail as $codes)
                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td >{{ $codes->qu_code }}</td>
                            <td>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->qu_question !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->answer_1 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->answer_2 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->answer_3 !!}</div><br>
                                <div class="text-wrap card-1 shadow2" style="-webkit-user-select: none;"> {!! $codes->answer_4 !!}</div><br>
                           
                            <td ><input type ="text" class="form-control" id='year_code_{{$codes->qu_code}}' /></td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='edit_{{$codes->qu_code}}'>
                                    <i class="fas fa-edit" style="font-size: 20px;"></i>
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
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.css">
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/mathjax/3.2.0/es5/tex-mml-chtml.min.js" integrity="sha512-9DkJEmXbL/Tdj8b1SxJ4H2p3RCAXKsu8RqbznEjhFYw0cFIWlII+PnGDU2FX3keyE9Ev6eFaDPyEAyAL2cEX0Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
  
    $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            var txtValue = $('#year_code_' + code).val();
            window.location.href = "<?php echo url('/'); ?>/qbank/question/year-add/change/" + code + "/" + txtValue;
        }
        
    });
}); 
</script>
@stop