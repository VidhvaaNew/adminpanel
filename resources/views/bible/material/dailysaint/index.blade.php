@extends('layouts.bible')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bible</li>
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
                  <h6 class="mb-0">Daily Saint View</h6>
                </div>
                <div class="col-6 text-end">
                      <a class="btn btn-outline-success btn-sm mb-0" href ="{{url('bible/material/dailysaint/entry')}}">New Entry</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('bible/material/dashboard')}}">Back</a>
                </div>

              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
            <div class="table-responsive-md">
                <table id="example" class="table table-striped table-bordered w-100" style="letter-spacing: 1px; font-family: Times New Roman, Times, serif;font-size: 16px;">
                    <thead>
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th style="width: 15%;">Date</th>
                            <th style="width: 20%;">Language</th>
                            <th style="width: 30%;">Saint Name</th>
                            <th style="width: 15%;">Status</th>
                            <th style="width: 15%;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="tbl_body">
                        @php $j = 1; @endphp
                        @foreach($categories as $task)
                        <tr>
                            <td>{{$j}}</td>
                            <td>{{$task->img_date}}</td>
                            <td>
                                @php
                                    $lang = match($task->ln_type) {
                                        'ta' => 'Tamil - தமிழ்',
                                        'ma' => 'Malayalam - മലയാളം',
                                        default => 'English'
                                    };
                                @endphp
                                <span>{{$lang}}</span>
                            </td>
                            <td>{{$task->saint_name}}</td>
                            <td>
                                @php $status = $task->saint_status == 1 ? 'Active' : 'In Active'; @endphp
                                <span style="color: {{ $task->saint_status == 1 ? 'green' : 'red' }}; font-weight:bold; font-size:18px;">
                                    {{$status}}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ url('bible/material/dailysaint/edit', $task->id) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                        @php $j++; @endphp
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
<script type="text/javascript" src="https://code.jquery.com/jquery-3.7.1.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/2.0.3/js/dataTables.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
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
    $('#example').DataTable( { } );

  $("#sh_form").validate({
          rules: {                      
              cat_code  : "required",
              ex_code   : "required",
              
          },                    
          messages: {
              cat_code  : "Category code is Empty",
              ex_code   : "Sub Category is Empty",
              
          },
          highlight: function(element) {
              $(element).closest('.form-group').addClass('has-error');
          },
          unhighlight: function(element) {
              $(element).closest('.form-group').removeClass('has-error');
          },
          submitHandler: function(form) {
              e.preventDefault();

              iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Hey',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
                        form.submit();
                       
             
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
      });
}); 
</script>
@stop