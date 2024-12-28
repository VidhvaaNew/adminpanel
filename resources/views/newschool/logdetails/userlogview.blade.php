@extends('layouts.school_new')


@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Log Details</h6>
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
                           <h6 class="mb-0">User Log Details<span style="color:red;"></span></h6>
                        </div>
                        <div class="col-6 text-end">
                                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/logdetails/userwise')}}">BACK</a>
                             </div> 
                       </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
                   
      </div>
  </div>
  </div>
  <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
            <table id="example" style="letter-spacing: 1px; font-family: Times New Roman, Times, serif;font-size: 16px;"  class="table table-striped table-bordered" style="width:100%" class="table table-striped" style="width:100%">
                 <thead>
                      <tr>
                         <th>No</th>
                         <th>User Code</th>
                         <th>User Name</th>
                         <th>User Mobile</th>
                         <th>User Email</th>
                         <th>User District</th>
                         <th>User State</th>
                         <th>Log Type</th>
                         <!--<th>Log Date</th>-->
                         <th>Created At</th>
                         <th>Updated At</th>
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
                               <td>{{$task->usercode}}</td> 
                               <td>{{$task->username}}</td>
                               <td>{{$task->usermobile}}</td>
                               <td>{{$task->usermail}}</td>
                               <td>{{$task->userdistrict}}</td>
                               <td>{{$task->userstate}}</td>
                               <td>{{$task->logtype}}</td>
                             
                               <td>{{$task->createdat}}</td>
                               <td>{{$task->updatedat}}</td>
                              
                        </tr>
                              @php($j++)
                       @endforeach
                       
                    </tbody>
              
              
                    
                </table>
                <table border="0" cellpadding="0" cellspacing="0">
                    <tbody>
                         <tr>
                              <td class="gutter">
                                           <div class="line number1 index0 alt2" style="display: none;">1
                                         </div>
                            </td><td class="code"><div class="container" style="display: none;"><div class="line number1 index0 alt2" style="display: none;">&nbsp;</div></div></td></tr>
                        
                     </tbody>
                </table>
            </div>
        </div>
    </div>
    
</div>

<style>

.c1
{
color:red;
font:bold;
font-size:16px;
}
.c
{
color:green;
font:bold;
font-size:16px;
}
    </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
@stop
@section('scripts')
@stop