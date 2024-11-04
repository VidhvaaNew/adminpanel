@extends('layouts.school_new')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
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
            <h6 class="mb-0">Question Edit</h6>
          </div>
          <?php $dwnUrl  = url('/')."/school-v2/online/question/view/two?cat_code=".$ctCode."&exam_code=".$examCode."&ln_code=".$ln_code; ?>
      
          <div class="col-6 text-end">
            <a class="btn btn-outline-primary btn-sm mb-0" href ="{{$dwnUrl}}">Back</a>
          </div>
        </div>

        <hr>

        <div class="row">
          <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left">
            <label style="font-size: 18px;"> ExamCode : {{$examCode}} </label> <br>
            <label style="font-size: 18px;"> Language : {{($ln_code == "LN01") ? "TAMIL" : "ENGLISH"}} </label> <br> 
            <label style="font-size: 18px;"> ExamName : {{$examName}} </label> <br>
          </div>
          <div class="col-12 col-sm-12 col-md-6 col-lg-6 align-items-left ">
              <label style="font-size: 18px;"> Board      : {{$ctName}} </label> <br>
              <label style="font-size: 18px;"> Board Exam : {{$exName}} </label> <br>
          </div>
        </div>
        <hr>
      </div>
      <div class="card-body px-4 pt-2 pb-2">
          <form role="form" id = "sh_form" method = "POST" action = "{{url('school-v2/online/question/update')}}" enctype="multipart/form-data">
              <input type = "hidden" id = "_token"        name ="_token"         value ="{{ csrf_token() }}" />
              <input type = "hidden" id = "exam_code"     name = "exam_code"     value = "{{$examCode}}" />
              <input type = "hidden" id = "ln_code"       name = "ln_code"       value = "{{$ln_code}}" />
              <input type = "hidden" id = "ques_code"     name = "ques_code"     value = "{{$scheduleCode}}" />
              <input type = "hidden" id = "ques_order"    name = "ques_order"    value = "{{$examOrder}}" />

              <div class="row">
                  <div class="col-4">
                      <label>Question Pattern</label>
                      <div class="mb-3">
                        <select class="form-control" id= "ques_pattern" name = "ques_pattern">
                            @if($Questions->on_pattern == "1") 
                                <option value='1' selected>Normal</option>
                            @else
                                <option value='1'>Normal</option>
                            @endif

                            @if($Questions->on_pattern == "2")
                                <option value='2' selected>Match the Following</option>
                            @else
                                <option value='2'>Match the Following</option>
                            @endif

                            @if($Questions->on_pattern == "3")
                                <option value='3' selected>Reasoning</option>
                            @else
                                <option value='3'>Reasoning</option>
                            @endif

                            @if($Questions->on_pattern == "4")
                                <option value='4' selected>Mathematical Equations</option>
                            @else
                                <option value='4'>Mathematical Equations</option>
                            @endif
                        </select>
                      </div>
                  </div>

                  <div class="col-4">
                      <label>Question Seconds</label>
                      <div class="mb-3">
                        <input type = "number" class="form-control" id= "ques_seconds" name = "ques_seconds" value = "{{$Questions->on_seconds}}">
                      </div>
                  </div>
              </div>

              <div class="row">
                   <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                      <label>Question <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                      <div class="mb-3">
                        <?php 
                          $matches = array();
                          $imgSrc  = "";
                          if (str_contains($Questions->on_question, '<img ')) 
                          { 
                              $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_question); 

                              preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_question, $matches);

                              if(sizeof($matches) > 0){
                                $imgSrc = $matches[0];
                              }
                              
                              echo "<textarea class='form-control' id= 'ques_question' name = 'ques_question'>$string</textarea>  ";
                          }
                          else {
                             echo "<textarea class='form-control' id= 'ques_question' name = 'ques_question'>$Questions->on_question</textarea>  ";
                          }
                        ?>
                        
                      </div>
                   </div>
                   <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <label>Question Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ques_image_url" name="ques_image_url" >
                      </div>
                  </div>
                  <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                      <?php 
                        if($imgSrc != ""){
                            echo $imgSrc;
                        }
                        else {
                            echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                        }
                      ?>
                  </div>
              </div>

                <div class="row">
                    <div class="col-12 col-sm-12 col-md-6 col-lg-6">

                        <div class = "row">
                            <div class="col-12 col-sm-12">
                                <label>First Answer <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                                <div class="mb-3">
                                <?php 
                                    $matches = array();
                                    $imgSrc  = "";
                                    if (str_contains($Questions->on_ans_1, '<img ')) 
                                    { 
                                      $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_ans_1); 
                                      preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_ans_1, $matches);

                                      if(sizeof($matches) > 0){
                                        $imgSrc = $matches[0];
                                      }
                                      echo "<textarea class='form-control' id= 'ans_1' name = 'ans_1'>$string</textarea>  ";
                                  }
                                  else {
                                     echo "<textarea class='form-control' id= 'ans_1' name = 'ans_1'>$Questions->on_ans_1</textarea>  ";
                                  }
                                ?>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               
                               <label>First Answer Image</label>
                               <div class="mb-3"><input type="file" class="form-control " id="ans_1_url" name="ans_1_url" ></div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <?php 
                                if($imgSrc != ""){
                                    echo $imgSrc;
                                }
                                else {
                                    echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                                }
                              ?>
                            </div>
                        </div>
                       
                  </div>
                  <div class="col-6">
                        <div class = "row">
                            <div class="col-12 col-sm-12">
                                <label>Second Answer <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                                <div class="mb-3">
                                <?php 
                                    $matches = array();
                                    $imgSrc  = "";
                                    if (str_contains($Questions->on_ans_2, '<img ')) 
                                    { 
                                      $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_ans_2); 
                                      preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_ans_2, $matches);

                                      if(sizeof($matches) > 0){
                                        $imgSrc = $matches[0];
                                      }
                                      echo "<textarea class='form-control' id= 'ans_2' name = 'ans_2'>$string</textarea>  ";
                                  }
                                  else {
                                     echo "<textarea class='form-control' id= 'ans_2' name = 'ans_2'>$Questions->on_ans_2</textarea>  ";
                                  }
                                ?>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               
                               <label>Second Answer Image</label>
                               <div class="mb-3"><input type="file" class="form-control " id="ans_2_url" name="ans_2_url" ></div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <?php 
                                if($imgSrc != ""){
                                    echo $imgSrc;
                                }
                                else {
                                    echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                                }
                              ?>
                            </div>
                        </div>
                  </div>
              </div>

              <div class="row">
                  <div class="col-6">
                        <div class = "row">
                            <div class="col-12 col-sm-12">
                                <label>Third Answer <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                                <div class="mb-3">
                                <?php 
                                    $matches = array();
                                    $imgSrc  = "";
                                    if (str_contains($Questions->on_ans_3, '<img ')) 
                                    { 
                                      $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_ans_3); 
                                      preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_ans_3, $matches);

                                      if(sizeof($matches) > 0){
                                        $imgSrc = $matches[0];
                                      }
                                      echo "<textarea class='form-control' id= 'ans_3' name = 'ans_3'>$string</textarea>  ";
                                  }
                                  else {
                                     echo "<textarea class='form-control' id= 'ans_3' name = 'ans_3'>$Questions->on_ans_3</textarea>  ";
                                  }
                                ?>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <label>Third Answer Image</label>
                               <div class="mb-3"><input type="file" class="form-control " id="ans_3_url" name="ans_3_url" ></div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <?php 
                                if($imgSrc != ""){
                                    echo $imgSrc;
                                }
                                else {
                                    echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                                }
                              ?>
                            </div>
                        </div>
                  </div>
                  <div class="col-6">
                      <div class = "row">
                            <div class="col-12 col-sm-12">
                                <label>Forth Answer <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                                <div class="mb-3">
                                <?php 
                                    $matches = array();
                                    $imgSrc  = "";
                                    if (str_contains($Questions->on_ans_4, '<img ')) 
                                    { 
                                      $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_ans_4); 
                                      preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_ans_4, $matches);

                                      if(sizeof($matches) > 0){
                                        $imgSrc = $matches[0];
                                      }
                                      echo "<textarea class='form-control' id= 'ans_4' name = 'ans_4'>$string</textarea>  ";
                                  }
                                  else {
                                     echo "<textarea class='form-control' id= 'ans_4' name = 'ans_4'>$Questions->on_ans_4</textarea>  ";
                                  }
                                ?>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <label>Fourth Answer Image</label>
                               <div class="mb-3"><input type="file" class="form-control " id="ans_4_url" name="ans_4_url" ></div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                               <?php 
                                if($imgSrc != ""){
                                    echo $imgSrc;
                                }
                                else {
                                    echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                                }
                              ?>
                            </div>
                        </div>
                  </div>
              </div>

               <div class="row">
                  <div class="col-6">
                      <label>Correct Answer</label>
                      <div class="mb-3">
                       <select class="form-control" id= "ques_correct_ans" name = "ques_correct_ans">
                            @if($Questions->on_correct_ans == "1") 
                                <option value='1' selected>A</option>
                            @else
                                <option value='1'>A</option>
                            @endif

                            @if($Questions->on_correct_ans == "2")
                                <option value='2' selected>B</option>
                            @else
                                <option value='2'>B</option>
                            @endif

                            @if($Questions->on_correct_ans == "3")
                                <option value='3' selected>C</option>
                            @else
                                <option value='3'>C</option>
                            @endif

                            @if($Questions->on_correct_ans == "4")
                                <option value='4' selected>D</option>
                            @else
                                <option value='4'>D</option>
                            @endif
                        </select>
                      </div>
                  </div>
                  <div class="col-6">
                      
                  </div>
              </div>

              <div class="row">
                  <div class="col-12">
                      <label>Explanation <span style = 'color: red'>(Add <b>*image*</b> for image)</span></label>
                      <div class="mb-3">
                        <?php 
                                $matches = array();
                                $imgSrc  = "";
                                if (str_contains($Questions->on_explain, '<img ')) 
                                { 
                                  $string =  preg_replace('/(<)([img])(\w+)([^>]*>)/', '*image*', $Questions->on_explain); 
                                  preg_match('/(<)([img])(\w+)([^>]*>)/', $Questions->on_explain, $matches);

                                  if(sizeof($matches) > 0){
                                    $imgSrc = $matches[0];
                                  }
                                  echo "<textarea class='form-control' id= 'ques_explain' name = 'ques_explain'>$string</textarea>  ";
                              }
                              else {
                                 echo "<textarea class='form-control' id= 'ques_explain' name = 'ques_explain'>$Questions->on_explain</textarea>  ";
                              }
                            ?>
                        
                      </div>
                      <label>Explanation Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ques_explain_url" name="ques_explain_url" >
                      </div>
                      <br>
                      <?php 
                        if($imgSrc != ""){
                            echo $imgSrc;
                        }
                        else {
                            echo "<img src = '".url('assets/img/placeholder.jpg')."' style = 'height:50px; width:100px;' alt = 'No Image' />";
                        }
                      ?>
                  </div>
              </div>

              <hr>
              <div class="row">
                  <div class="col-6">
                       <button type="submit" id = "btn_submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Update</button>
                  </div>
              </div>
          </form>
      </div>
    </div>
  </div>
</div>
 

@stop
@section('scripts')
<script src="//cdn.ckeditor.com/4.15.1/full/ckeditor.js"></script>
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
  
   CKEDITOR.replace( 'ques_question', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'ans_1', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'ans_2', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'ans_3', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'ans_4', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

   CKEDITOR.replace( 'ques_explain', {
       height:"100px",
        toolbarGroups : [
            { name: 'document', groups: [ 'mode' ] },
            { name: 'basicstyles', groups: [ 'basicstyles', 'cleanup' ] },
            { name: 'styles' },
            { name: 'colors' }
        ]
    });

    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        
        var z =[];
        z = checkData();
        
        if(z[0] == 0)
        {
            iziToast.question({
                timeout: 20000,
                close: false,
                overlay: true,
                displayMode: 'once',
                id: 'question',
                zindex: 999,
                title: 'Vidhvaa Schedule Exam ',
                message: 'Are you sure?',
                position: 'center',
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
             
                        $('#sh_form').submit();
             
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
        else 
        {
            iziToast.error({
                title: 'Error',
                balloon:true,
                position: 'center',
                message: z[1],
            });
                    
        }
        
        
        
        
    });


    function checkData()
    {
        var z = [];
        z[0] = 0;
        z[1] = "None";
        
        if($("#ques_pattern").val() == "") {
            z[0] = 1;
            z[1] = "Please Enter Pattern";
        }

        if($("#ques_seconds").val() == "") {
            z[0] = 1;
            z[1] = "Please Enter Seconds";
        }
      
        if(CKEDITOR.instances['ques_question'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Question";
        }
        
        if(CKEDITOR.instances['ans_1'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter First Option";
        }
        
        if(CKEDITOR.instances['ans_2'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Second Option";
        }
        
        if(CKEDITOR.instances['ans_3'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Third Option";
        }
        
        if(CKEDITOR.instances['ans_4'].getData() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Fourth Option";
        }
       
        
       
        
        if($("#correct_ans").val() == "")
        {
            z[0] = 1;
            z[1] = "Please Enter Correct Answer";
        }
        
        
        
        return z;
    }

}); 
</script>
@stop