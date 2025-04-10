<<<<<<< Updated upstream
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
              <div class="table-responsive">
            <table id="example" style="letter-spacing: 1px; font-family: Times New Roman, Times, serif;font-size: 16px;"  class="table table-striped table-bordered" style="width:100%" class="table table-striped" style="width:100%">
                 <thead>
                      <tr>
                         <th>No</th>
                         <!--<th>Image Code</th>-->
                         <th>Date</th>
                         <th>Language</th>
                         <th>Saint Name</th>
                         <!-- <th>Saint Content</th>
                        <th>IOS Content</th>-->
                         <th>Status</th>
                         <th>Action</th>
                    </tr>
                </thead>
               
                      <tbody id="tbl_body">
                        <?php
                            $str = "";
                            $j = 1;
                        ?>
                        @foreach($categories as $task)
                        <tr>
                               <td><?php echo $j; ?></td> 
                               <!--<td>{{$task->img_code}}</td>-->
                               <td>{{$task->img_date}}</td>
                              <td> <?php
                                    $stat1 = "English";
                                    if($task->ln_type == 'ta') {
                                        $stat1 = "Tamil - தமிழ்";
                                        ?><span >{{$stat1}}</span>
                                        <?php }else if ($task->ln_type == 'ma'){ 
                                            $stat1 = "Malayalam - മലയാളം";?>
                                            <span >{{$stat1}}</span>
                                        <?php
                                        }
                                        else{?>
                                            <span >{{$stat1}}</span>
                                        <?php
                                        }?>
                                        
                                   </td>
                              <td style="height: 50px;">{{$task->saint_name}}</td>
                            
                                  <td> <?php
                                    $stat = "In Active";
                                    if($task->saint_status == 1) {
                                        $stat = "Active";
                                        ?><span style="color:green;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php }else{?>
                                            <span style="color:red;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php
                                        }?>
                                        
                                   </td>
                               <td style = 'padding:0.2px 0.2px;'> &nbsp;&nbsp;<a href="{{ url('bible/material/dailysaint/edit',$task->id) }}" class=''><i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                              
                                </td>
                        </tr>
                              @php($j++)
                       @endforeach
                       
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0">
                    <tbody>
                         <tr>
                              <td class="gutter"><div class="line number1 index0 alt2" style="display: none;">1
                            </div>
                            </td><td class="code"><div class="container" style="display: none;"><div class="line number1 index0 alt2" style="display: none;">&nbsp;</div></div></td></tr>
                        
                        
                        </tbody></table>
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
=======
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
              <div class="table-responsive">
            <table id="example" style="letter-spacing: 1px; font-family: Times New Roman, Times, serif;font-size: 16px;"  class="table table-striped table-bordered" style="width:100%" class="table table-striped" style="width:100%">
                 <thead>
                      <tr>
                         <th>No</th>
                         <!--<th>Image Code</th>-->
                         <th>Date</th>
                         <th>Language</th>
                         <th>Saint Name</th>
                         <!-- <th>Saint Content</th>
                        <th>IOS Content</th>-->
                         <th>Status</th>
                         <th>Action</th>
                    </tr>
                </thead>
               
                      <tbody id="tbl_body">
                        <?php
                            $str = "";
                            $j = 1;
                        ?>
                        @foreach($categories as $task)
                        <tr>
                               <td><?php echo $j; ?></td> 
                               <!--<td>{{$task->img_code}}</td>-->
                               <td>{{$task->img_date}}</td>
                              <td> <?php
                                    $stat1 = "English";
                                    if($task->ln_type == 'ta') {
                                        $stat1 = "Tamil - தமிழ்";
                                        ?><span >{{$stat1}}</span>
                                        <?php }else if ($task->ln_type == 'ma'){ 
                                            $stat1 = "Malayalam - മലയാളം";?>
                                            <span >{{$stat1}}</span>
                                        <?php
                                        }
                                        else{?>
                                            <span >{{$stat1}}</span>
                                        <?php
                                        }?>
                                        
                                   </td>
                              <td style="height: 50px;">{{$task->saint_name}}</td>
                            
                                  <td> <?php
                                    $stat = "In Active";
                                    if($task->saint_status == 1) {
                                        $stat = "Active";
                                        ?><span style="color:green;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php }else{?>
                                            <span style="color:red;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php
                                        }?>
                                        
                                   </td>
                               <td style = 'padding:0.2px 0.2px;'> &nbsp;&nbsp;<a href="{{ url('bible/material/dailysaint/edit',$task->id) }}" class=''><i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                              
                                </td>
                        </tr>
                              @php($j++)
                       @endforeach
                       
                    </tbody>
                </table>
                <table border="0" cellpadding="0" cellspacing="0">
                    <tbody>
                         <tr>
                              <td class="gutter"><div class="line number1 index0 alt2" style="display: none;">1
                            </div>
                            </td><td class="code"><div class="container" style="display: none;"><div class="line number1 index0 alt2" style="display: none;">&nbsp;</div></div></td></tr>
                        
                        
                        </tbody></table>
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
>>>>>>> Stashed changes
@stop