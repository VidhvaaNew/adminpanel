@extends('layouts.school_new')


@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Subjects</h6>
</nav>
@stop
@section('content')

   <div class="container-fluid py-4">
      <!-- Your coding -->

      <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                       <div class="col-6 d-flex align-items-center">
                           <h6 class="mb-0">Subjects Details</h6>
                        </div>
                              <div class="col-6 text-end">
                               <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/subjects/Add')}}">ADD</a>
                             </div>
                       </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
                   
      </div>
  </div>
  </div>
      <!-- EndCoding-->
      <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
            <table id="example" style="letter-spacing: 1px; font-family: Times New Roman, Times, serif;font-size: 16px;"  class="table table-striped table-bordered" style="width:100%" class="table table-striped" style="width:100%">
                 <thead>
                      <tr>
                      <th>No</th>
                       <th>Subject Name</th>
                         <th>Subject  Tamil</th>
                         <th>Subject g1</th>
                         <th>Subject g1 Tamil</th>
                         <th>Subject g2</th>
                         <th>Subject g2 Tamil</th>
                         <th>Subject Type</th>
                         <th>Subject Order</th>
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
                               <td>{{$task->sb_name}}</td>
                               <td>{{$task->sb_name_tamil}}</td>
                               <td>{{$task->sb_name_g2}}</td>
                               <td>{{$task->sb_name_g2_tamil}}</td>
                               <td>{{$task->sb_name_g1}}</td>
                               <td>{{$task->sb_name_g1_tamil}}</td>
                               <td style="font-size:18px;"> <?php
                                    $stat = "Book Back Questions";
                                    if($task->sb_type == "gs") {
                                        $stat = "General Studies";
                                        ?>{{$stat}}
                                        <?php } else if($task->sb_type == "la"){$stat = "Language Studies";?>
                                            {{$stat}}
                                            <?php }else{?>  
                                                {{$stat}} 
                                               <?php }
                                               ?>
                                        
                                   </td>
                               <td>{{$task->sb_order}}</td>
                               <td> <?php
                                    $stat = "In Active";
                                    if($task->sb_status == 1) {
                                        $stat = "Active";
                                        ?><span style="color:green;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php }else{?>
                                            <span style="color:red;font-weight:bold;font-size:18px;" >{{$stat}}</span>
                                        <?php
                                        }?>
                                        
                                   </td>
                               <td style = 'padding:0.2px 0.2px;'> &nbsp;&nbsp;<a href="{{ url('aspirant/subjects/edit',$task->id) }}" class=''><i class="fas fa-edit"></i></a>&nbsp;&nbsp;
                              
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
<script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
  

$('.status').click(function(e){
    e.preventDefault();
   
    var post_id = $(this).data("id");
   
  
  
iziToast.question({
    overlay: true,
    toastOnce: true,
    id: 'question',
    title: 'Hey',
    message: 'Are you sure u want to update status?',
    position: 'center',

    buttons: [
        ['<button><b>YES</b></button>', function (instance, toast) {

            instance.hide({ transitionOut: 'fadeOut' }, toast);
            window.location.href = "<?php echo url('/'); ?>/aspirant/appsettings/status/" + post_id;
}, true],
    
      ['<button>NO</button>', function (instance, toast) {

            instance.hide({ transitionOut: 'fadeOut' }, toast);

        }]
    ]
});

});
});
    </script>

@stop
@section('scripts')
@stop