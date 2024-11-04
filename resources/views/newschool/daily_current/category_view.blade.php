@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Current Affairs</h6>
</nav>
@stop
@section('content')

    <!-- Your code here-->
    <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Category View</h6>
                </div>
              
                <div class="col-6 text-end">
                  <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('school-v2/daily/current/category/entry')}}">Add Category</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/material/dashboard')}}">Back</a>
                </div>
              </div>

              <br>

             
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <div class="table-responsive">
                <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th>NO</th>
                        <th>Code</th>
                        <th>Category Code (ENGLISH)</th>
                        <th>Category Code (TAMIL)</th>
                        <th>Image</th>
                        <th>Status</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                        <?php
                        
                            $str = "";
                            $j = 1;
                            foreach($category as $d)
                            {
                                $str = $str . "<tr><td>".$j."</td><td>".$d->cat_code."</td>";
                                
                                $stat = "NONE";
                                
                                if($d->cat_status == "1") {
                                    $stat = "ACTIVE";
                                }
                                else if($d->cat_status == "2") {
                                    $stat = "INACTIVE";
                                }

                                $dt = explode(" ", $d->on_date);
                                
                                $str = $str . "<td>".$d->cat_name."</td>";
                                $str = $str . "<td>".$d->cat_name_tamil."</td>";
                                $str = $str . "<td><img src='".$d->cat_image_url."' style = 'width:200px;height:150px' class='img-fluid' /></td>";
                                $str = $str . "<td>".$stat."</td>";
                              
                        
                                $str = $str . "<td style = 'padding:2px 3px;'><button class='btn btn-success btn-small' id='edit_".$d->cat_code."'>
                                                Edit</button>&nbsp;&nbsp;";
                                                
                                $str = $str . "<button class='btn btn-warning btn-small' id='status_".$d->cat_code."'>
                                                Change Status</button></td></tr>";
                                $j++;
                            }
                            
                            echo $str;
                        
                        ?>
                    </tbody>
                </table>
            </div>
            </div>
          </div>
    
    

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
                            var code = nid[1];
                            window.location.href = "<?php echo url('/'); ?>/aspirant/daily/current/category/edit/" + code;
                 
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
            
            var nid1=gid.split("status_");
            if(nid1.length>1)
            {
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
                            var code = nid1[1];
                            window.location.href = "<?php echo url('/'); ?>/aspirant/daily/current/category/status/" + code;
                 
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
@stop