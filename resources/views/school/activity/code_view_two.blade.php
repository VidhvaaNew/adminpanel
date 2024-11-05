@extends('layouts.school')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">School</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Activity</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Daily Activity Codes</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school/activity/exam/entry')}}">Add Code</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school/activity/dashboard')}}">Back</a>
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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Date</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Board</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Standard</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Medium</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Group</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Subject</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Exam Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Set Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Edit</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder">Status</th>
                     
                    </tr>
                  </thead>
                  <tbody id="tbl_body">
                    
                    @php ($j = 1)
                    @foreach($dailyTasks as $codes)

                        @php ($grName = "-")
                        @foreach($group as $gr)
                            @if($codes->gr_code == $gr->group_code)
                               @php ($grName = $gr->group_name)
                            @endif
                        @endforeach

                        @php ($sbName = "-")
                        @foreach($subject as $gr)
                            @if($codes->subject_code == $gr->subject_code)
                              @php ($sbName = $gr->subject_name) 
                            @endif
                        @endforeach

                        <tr>
                            <td style="text-align: center;">{{ $j }}</td>
                            <td>{{ $codes->activity_code }}</td>
                            <td>{{ $codes->activity_date }}</td>
                            <td>{{ $board->board_code }} </br>
                                {{ $board->board_name }}
                            </td>
                            <td>{{ $standard->standard_code }} </br>
                                {{ $standard->standard_name }}
                            </td>
                             <td>{{ $codes->language_code }} </br>
                                {{ $languages->language_name }}
                            </td>
                            <td>{{ $codes->group_code }} </br>
                                {{ $grName }}
                            </td>
                            <td>{{ $codes->subject_code }} </br>
                                {{ $sbName }}
                            </td>


                            <td>{{ $codes->exam_name }}</td>
                            <td>{{ $codes->activity_status === "1" ? "ACTIVE" : "INACTIVE" }}</td>
                            <td>
                                <button class='btn btn-sm btn-outline-danger' id='edit_{{base64_encode($codes->daily_code)}}'>
                                    <i class="fa fa-eye fa-2x" aria-hidden="true" style="font-size:20px;"></i>
                                </button>
                            </td>
                            <td>
                                <button class='btn btn-sm btn-outline-success' id='status_{{base64_encode($codes->daily_code)}}'>
                                    <i class="fas fa-toggle-off" aria-hidden="true" style="font-size:20px;"></i>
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
            window.location.href = "<?php echo url('/'); ?>/school/activity/exam/edit/" + code;
        }

        var gid1=this.id;
        var nid1=gid.split("status_");
        if(nid1.length>1)
        {
            var code = nid1[1];
            window.location.href = "<?php echo url('/'); ?>/school/activity/exam/change-status/" + code;
        }

       
        
    });
}); 
</script>
@stop