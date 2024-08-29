@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Chapters</h6>
</nav>
@stop

@section('content')
@foreach($categories as $current)
              @endforeach
   <div class="container-fluid py-4">
      <!-- Your coding -->

      <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="card-header pb-0">
                    <div class="row">
                       <div class="col-6 d-flex align-items-center">
                           <h6 class="mb-0">Chapters Change</h6>
                        </div>
                              <div class="col-6 text-end">
                              <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/chapters/Add')}}">Add</a>
                                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/chapters')}}">View</a>
                                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('school-v2/chapters/search')}}">Search</a>
                             </div>
                       </div>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
             
                   <form role="form" id = "board_form" method = "POST"  action="{{url('school-v2/chapters/update',$current->id)}}">
                    <input type="hidden" name="_token" value="TUlsKrU5SARcBTd2FtUpvWqRCHbVhL2NM6V4ysVa" />
            <div class="row">
                  <div class="col-3">
                      <label>Select Category Name</label>
                         <div class="mb-3">
                           <select  class="form-control" name="ct_code"  required    id="catcode">
                           <option value=" {{$current->ccode }}" selected > {{$current->cname }}</option>
                           @foreach($cat as $code)
                            <option value="{{$code->ct_code}}"> {{$code->ct_name }}</option>
                        @endforeach
                           </select>
                            <!-- <input type="text" class="form-control" placeholder="Enter ..."  name="exam_name" required>-->
                        </div>
                  </div>
             
                  <div class="col-3">
                      <label>Exam Name</label>
                         <div class="mb-3">
                         <select  class="form-control" name="ex_code" id="examcode"  required >
                         <option value=" {{$current->ecode }}" selected > {{$current->ename }}</option>
                        </select>
                            <!-- <input type="text" class="form-control" placeholder="Enter ..."  name="exam_name" required>-->
                        </div>
                  </div>
             </div>
             <div class="row">
                  <div class="col-3">
                      <label>Subject Name</label>
                         <div class="mb-3">
                         <select  class="form-control" name="sb_code"  required >
                         <option value=" {{$current->scode }}" selected > {{$current->sname }}</option>
                           @foreach($subject as $subject)
                            <option value="{{$subject->sb_code}}"> {{$subject->sb_name}}</option>
                        @endforeach
                        </select>
                            <!-- <input type="text" class="form-control" placeholder="Enter ..."  name="exam_name" required>-->
                        </div>
                  </div>
             </div>
           
            <div class="row">
                 <div class="col-3">
                      <label>Chapter Order</label>
                         <div class="mb-3">
                         <select  class="form-control"  name="ch_order" required >
                         <option value=" {{$current->ch_order}}" selected > {{$current->ch_order }}</option>
                                 <?php for( $i=1; $i<=25; $i++ ){ ?>
                                     <option value="{{$i}}">{{$i}}</option> 
                                 <?php } ?>
                        </select>
                   </div> </div>
                  <div class="col-3">
                      <label>Chapter Part</label>
                         <div class="mb-3">
                          <select class="form-control"  name="chapter_part"> 
                          <option value=" {{$current->chapter_part}}" selected > {{$current->chapter_part}}</option>
                                  <option value="A">A</option>
                                  <option value="B">B</option>
                                  <option value="C">C</option>
                           </select>
                        </div>
                  </div>
             </div>
             <div class="row">
                  <div class="col-3">
                      <label>Chapter Name English</label>
                         <div class="mb-3">
                             <textarea class="form-control" placeholder="Enter ..."  name="ch_name_english" >{{$current->ch_name_english}}</textarea>
                        </div>
                 </div>
             <div class="col-3">
                      <label>Chapter Name Tamil</label>
                         <div class="mb-3">
                             <textarea class="form-control" placeholder="Enter ..."  name="ch_name_tamil" >{{$current->ch_name_tamil}}</textarea>
                        </div>
                  </div>
             </div>
             <div class="row">
                  <div class="col-3">
                      <label>Chapter Status</label>
                         <div class="mb-3">
                        <select  class="form-control"  name="ch_status"  >
                         <?php $status=($current->ca_status == 0) ? 'Inactive' : 'Active'; ?>
                                  <option value="{{$current->ch_status}}" selected > {{$status}}</option>
                                  <option value="1">Active</option>
                                  <option value="0">In Active</option>
                                 
                            </select>
                             
                        </div>
                  </div>
             </div>
           
<hr>
            <div class="row">
                 <div class="col-6">
                    <button type="submi" id = "btn_submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Change</button>
                 </div>
            </div>
         
        </form>
      </div>
  </div>
  </div>
      <!-- EndCoding-->
      
    
</div>

<style>
        .toast {
    left: 80%;
    top:50%;
    position: fixed;
    transform: translate(-50%, 0px);
    z-index: 9999;
}
     </style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css" integrity="sha512-O03ntXoVqaGUTAeAmvQ2YSzkCvclZEcPQu1eqloPaHfJ5RuNGiS4l+3duaidD801P50J28EHyonCV06CUlTSag==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script src="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/js/iziToast.min.js" integrity="sha512-Zq9o+E00xhhR/7vJ49mxFNJ0KQw1E1TMWkPTxrWcnpfEFDEXgUiwJHIKit93EW/XxE31HSI5GEOW06G6BF1AtA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script> 
 
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
 <script>
    $(document).ready(function() {

$('#catcode').on('change', function () {
   
            var catcode = this.value;
            $("#examcode").html('');
            $.ajax({
                url: "{{url('school-v2/chapters/checkexamcode')}}",
                type: "POST",
                data: {
                     cat_code: catcode,
                    _token: '{{csrf_token()}}'
                },
                dataType: 'json',
                success: function (result) {
                  
                    $('#examcode').html('<option value="">Select Exam Name</option>');
                    $.each(result.examcodes, function (key, value) {
                        //alert(value.ex_name)
                        $("#examcode").append('<option value="' + value
                            .ex_code+ '">' + value.ex_name + '</option>');
                    });
                    //$('#city-dd').html('<option value="">Select City</option>');
                }
            });
        });

    });
  </script>
  @if (session('alert'))
<script>
$(document).ready(function() {

    iziToast.success({
    title: 'OK',
    position: 'center',
    message: 'data updated successfully..!',
});

});
</script>
@endif

@if (session('alertdanger'))
<script>
$(document).ready(function() {

    iziToast.warning({
    title: 'Sorry',
    position: 'center',
    message: 'Sorry already  name exsits......',
});

});
</script>
@endif
@stop
@section('scripts')
@stop