@extends('layouts.aspirant')
@section('styles')
    <style type = "text/css">
        table, th, td {font-size:13px;}
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/eonasdan-bootstrap-datetimepicker/4.17.47/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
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
              <h6 class="mb-0">Current Affairs Details</h6>
            </div>
          
            <div class="col-6 text-end">
              <a class="btn btn-outline-danger btn-sm mb-0" href ="{{url('aspirant/daily/current/entry')}}">Add Current Affairs</a>
              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/daily/current/view/one')}}">Back</a>
            </div>
          </div>

          <br>

        </div>
        <div class="card-body px-4 pt-2 pb-2">
          <!-- Add your data --> 
            <div class = "row">
                <div class = "col-2 col-sm-2">
                    <label style="font-size:16px;">Date</label>
                </div>
                <div class = "col-3 col-sm-3">
                   <label style="font-size:16px;"><b>{{$curDate}} </b></label>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                      <tr>
                        <th>NO</th>
                        <th>Code</th>
                        <th>Category</th>
                        <th>Image Url</th>
                        <th>Image</th>
                        <th>Content</th>
                        <th>Status</th>
                        <th>Action</th>
                        
                      </tr>
                    </thead>
                    <tbody id="tbl_body">
                        <?php
                        
                            $str = "";
                            $j = 1;
                            foreach($current as $d)
                            {
                                $str = $str . "<tr><td>".$j."</td><td>".$d->cur_code."</td>";
                                
                                $stat = "NONE";
                                
                                if($d->cur_status == "1") {
                                    $stat = "ACTIVE";
                                }
                                else if($d->cur_status == "2") {
                                    $stat = "INACTIVE";
                                }

                                $catName = "-";

                                foreach($category as $cat)
                                {
                                    if($cat->cat_code == $d->cat_code){
                                        $catName = $cat->cat_name;
                                        break;
                                    }
                                }

                                $str = $str . "<td>".$d->cat_code."-".$catName."</td>";
                                $str = $str . "<td>".$d->cur_image_url."</td>";

                                $str = $str . "<td><img src='".$d->cur_image_url."' style = 'width:300px;height:auto' class='img-fluid' /></td>";
                                
                                $str = $str . "<td><div class='text-wrap' >".$d->cur_content."</div><br>";
                                $str = $str . "<div class='text-wrap' ><label style = 'font-size:20px;'><b>More Content :</label> <br>".$d->more_content."</div></td>";
                                
                                $str = $str . "<td>".$stat."<br>";
                                $str = $str . "<button class='btn btn-danger btn-small' id='change_".$d->cur_code."'>Change Status</button></td>";
                              
                        
                                $str = $str . "<td style = 'padding:2px 3px;'><button class='btn btn-success btn-small' id='edit_".$d->cur_code."'>
                                                Edit</button></td>";
                                                
                               
                                $j++;
                            }
                            
                            echo $str;
                        
                        ?>
                    </tbody>
                </table>
            </div>

                
              
           
           <!-- End Form -->
            
        </div>
        </div>
    </div>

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

            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Daily Current Affairs ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
                        var code = nid[1];
                        window.location.href = "<?php echo url('/'); ?>/aspirant/daily/current/edit/" + code;
             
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

        var nid1=gid.split("change_");
        if(nid1.length>1)
        {

            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Daily Current Affairs ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
                        var code = nid1[1];
                        window.location.href = "<?php echo url('/'); ?>/aspirant/daily/current/status/" + code;
             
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