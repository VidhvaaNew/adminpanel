@extends('layouts.school')
@section('styles')  
    <style type="text/css">
      p { font-size: 14px !important; }
      td { font-size: 14px !important; }
          .card-1 { background:#ffffff;padding: 5px 5px; max-width: 360px; border:0px; border-radius: 20px; margin: 3px auto; }
          .highlight { font-weight: bold; color: #294; }
          .shadow1 { box-shadow: 0 5px 10px rgba(154,160,185,.05), 0 15px 40px rgba(166,173,201,.2); }
          .shadow2 { box-shadow: 0 7px 30px -10px rgba(150,170,180,0.5); }
         
          * { -webkit-user-select: none; }
    </style>
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Online Exam</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Question View</h6>
                </div>
              
                <div class="col-6 text-end">
                  <?php $dwnUrl  = url('/')."/school/online/question/create/".base64_encode($examCode); ?>
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{$dwnUrl}}">Add Question</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/online/question/view/one')}}">Back</a>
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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Order</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Pattern</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Seconds</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Question</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Correct Ans</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Explanation</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Action</th>
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($dailyTaskQuestion as $codes)
                        <tr id = "pos_{{ $codes->qs_order }}">
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->qs_code }}</td>
                            <td>{{ $codes->qs_order }}</td>
                            <td>{{ $codes->qs_pattern }}</td>
                            <td>{{ $codes->qs_seconds }}</td>
                            <?php
                                $qsQuestion = $codes->qs_question;

                                if (strpos($qsQuestion, '&lt;images&gt;') !== false) {
                                   $qsQuestion = str_replace("&lt;images&gt;", "<img src ='".$codes->qs_image_url."'  style = 'max-width:100%;height:auto;' />", $qsQuestion);
                                }

                                $qsAnsOne = $codes->ans_1;

                                if (strpos($qsAnsOne, '&lt;images&gt;') !== false) {
                                   $qsAnsOne = str_replace("&lt;images&gt;", "<img src ='".$codes->ans_1_image."' style = 'max-width:100%;height:auto;' />", $qsAnsOne);
                                }

                                $qsAnsTwo = $codes->ans_2;

                                if (strpos($qsAnsTwo, '&lt;images&gt;') !== false) {
                                   $qsAnsTwo = str_replace("&lt;images&gt;", "<img src ='".$codes->ans_2_image."' style = 'max-width:100%;height:auto;' />", $qsAnsTwo);
                                }

                                $qsAnsTee = $codes->ans_3;

                                if (strpos($qsAnsTee, '&lt;images&gt;') !== false) {
                                   $qsAnsTee = str_replace("&lt;images&gt;", "<img src ='".$codes->ans_3_image."' style = 'max-width:100%;height:auto;' />", $qsAnsTee);
                                }

                                $qsAnsFor = $codes->ans_4;

                                if (strpos($qsAnsFor, '&lt;images&gt;') !== false) {
                                   $qsAnsFor = str_replace("&lt;images&gt;", "<img src ='".$codes->ans_4_image."' style = 'max-width:100%;height:auto;' />", $qsAnsFor);
                                }

                                $qsExpUrl = $codes->qs_explain;

                                if (strpos($qsExpUrl, '&lt;images&gt;') !== false) {
                                   $qsExpUrl = str_replace("&lt;images&gt;", "<img src ='".$codes->qs_explain_image."' style = 'max-width:100%;height:auto;' />", $qsExpUrl);
                                }

                            ?>
                            <td>
                                <div class="text-wrap card-1 shadow2" > {!! $qsQuestion !!}</div><br>
                                <div class="text-wrap card-1 shadow2" > {!! $qsAnsOne !!}</div><br>
                                <div class="text-wrap card-1 shadow2" > {!! $qsAnsTwo !!}</div><br>
                                <div class="text-wrap card-1 shadow2" > {!! $qsAnsTee !!}</div><br>
                                <div class="text-wrap card-1 shadow2" > {!! $qsAnsFor !!}</div><br>
                            </td>
                            <td>{{ $codes->correct_ans }}</td>
                            <td><div class="text-wrap card-1 shadow2"> {!! $qsExpUrl !!}</div></td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='edit_{{base64_encode($codes->qs_code)}}'>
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
 

@stop
@section('scripts')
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
    //getCurrentPosition();

    function getCurrentPosition()
    {
      var url        = new URL(document.URL);
      var posCode    = url.searchParams.get("pos");
      alert(posCode);
    }

    $('#tbl_body').delegate('button', 'click', function(e) {
        e.preventDefault();
        var gid=this.id;
        var nid=gid.split("edit_");
        if(nid.length>1)
        {
            var code = nid[1];
            window.location.href = "<?php echo url('/'); ?>/school/online/question/edit/" + code;
        }
        
    });
}); 
</script>
@stop