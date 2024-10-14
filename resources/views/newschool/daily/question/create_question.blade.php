@extends('layouts.school_new')
@section('styles')  
    <link rel="stylesheet" href="https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.css">
    <!-- include summernote css/js -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.css" rel="stylesheet">
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Classmate</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Daily Task</h6>
</nav>
@stop
@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="row">
          <div class="col-6 d-flex align-items-center">
            <h6 class="mb-0">Question Entry</h6>
          </div>
          <?php $dwnUrl  = url('/')."/school-v2/daily/question/view/two?cat_code=".$ctCode."&exam_code=".$examCode."&ln_code=".$ln_code; ?>
      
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
          <form role="form" id = "sh_form" method = "POST" action = "{{url('school-v2/daily/question/store')}}" enctype="multipart/form-data">
              <input type = "hidden" id = "_token"        name ="_token"         value ="{{ csrf_token() }}" />
              <input type = "hidden" id = "exam_code"     name = "exam_code"     value = "{{$examCode}}" />
              <input type = "hidden" id = "ln_code"       name = "ln_code"       value = "{{$ln_code}}" />

              <div class="row">
                  <div class="col-4">
                      <label>Question Order</label>
                      <div class="mb-3">
                        <select class="form-control" id= "ques_order" name = "ques_order">
                            <option value=''>--Select Order--</option>
                            @for($i = 1; $i <= 250; $i++)
                              <option value='{{$i}}'>{{$i}}</option>
                            @endfor
                        </select>
                      </div>
                  </div>
                  <div class="col-4">
                      <label>Question Pattern</label>
                      <div class="mb-3">
                        <select class="form-control" id= "ques_pattern" name = "ques_pattern">
                            <option value='1'>Normal</option>
                            <option value='2'>Match the Following</option>
                            <option value='3'>Reasoning</option>
                            <option value='4'>Mathematical Equations</option>
                           
                        </select>
                      </div>
                  </div>

                  <div class="col-4">
                      <label>Question Seconds</label>
                      <div class="mb-3">
                        <input type = "number" class="form-control" id= "ques_seconds" name = "ques_seconds" >
                      </div>
                  </div>
              </div>

              <div class="row">
                    <div class="col-12">
                      <label>Question (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ques_question" name = "ques_question"></textarea>  
                      </div>
                    </div>
                    <div class="col-12">
                      <label>Question Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ques_image_url" name="ques_image_url" >
                      </div>
                    </div>
                </div>

              <div class="row">
                  <div class="col-6">
                      <label>First Answer (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ans_1" name = "ans_1"></textarea>  
                      </div>
                      <br>
                      <label>Ans 1 Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ans_1_url" name="ans_1_url" >
                      </div>
                  </div>
                  <div class="col-6">
                      <label>Second Answer (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ans_2" name = "ans_2"></textarea>  
                      </div>
                      <br>
                      <label>Ans 2 Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ans_2_url" name="ans_2_url" >
                      </div>
                  </div>
              </div>

              <div class="row">
                  <div class="col-6">
                      <label>Third Answer (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ans_3" name = "ans_3"></textarea>  
                      </div>
                      <br>
                      <label>Ans 3 Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ans_3_url" name="ans_3_url" >
                      </div>
                  </div>
                  <div class="col-6">
                      <label>Fourth Answer (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ans_4" name = "ans_4"></textarea>  
                      </div>
                      <br>
                      <label>Ans 4 Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ans_4_url" name="ans_4_url" >
                      </div>
                  </div>
              </div>

               <div class="row">
                  <div class="col-6">
                      <label>Correct Answer</label>
                      <div class="mb-3">
                       <select class="form-control" id= "ques_correct_ans" name = "ques_correct_ans">
                            <option value='1'>A</option>
                            <option value='2'>B</option>
                            <option value='3'>C</option>
                            <option value='4'>D</option>
                        </select>
                      </div>
                  </div>
                  <div class="col-6">
                      
                  </div>
              </div>

              <div class="row">
                  <div class="col-12">
                      <label>Explanation (Add <b>*image*</b> for image)</label>
                      <div class="mb-3">
                        <textarea class="form-control" id= "ques_explain" name = "ques_explain"></textarea>  
                      </div>
                      <label>Explanation Image</label>
                      <div class="mb-3">
                        <input type="file" class="form-control " id="ques_explain_url" name="ques_explain_url" >
                      </div>
                  </div>
              </div>

              <hr>
              <div class="row">
                  <div class="col-6">
                       <button type="submit" id = "btn_submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Add</button>
                  </div>
              </div>
          </form>
      </div>
    </div>
  </div>
</div>
 

@stop
@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/summernote@0.9.0/dist/summernote.min.js"></script>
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
            $(document).ready(function()  {
                iziToast.success({ title: 'OK', position: 'center', backgroundColor: '#cb0c9f', titleColor: '#ffffff', messageColor: '#ffffff', message: '".$message."'});
            });
            </script>";
        }
        else 
        {
            echo "<script>
            $(document).ready(function() {
                iziToast.error({ title: 'Error!', position: 'center', message: '".$message."'});
            });
            </script>";
        }
        session()->forget('Result');
    }
?>
<script type="importmap">
  {
      "imports": {
          "ckeditor5": "https://cdn.ckeditor.com/ckeditor5/42.0.0/ckeditor5.js",
          "ckeditor5/": "https://cdn.ckeditor.com/ckeditor5/42.0.0/"
      }
  }
</script>
<script type="module">

    let quesEditor, ans1Editor, ans2Editor, ans3Editor, ans4Editor, expEditor;
    import {
        ClassicEditor, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, 
        Superscript, Underline, Font, Alignment, SourceEditing } from 'ckeditor5';

    /*ClassicEditor
        .create( document.querySelector( '#ques_question' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.quesEditor = editor; } )
        .catch( error => { console.error( error ); } );*/

    ClassicEditor
        .create( document.querySelector( '#ans_1' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.ans1Editor = editor; } )
        .catch( error => { console.error( error ); } );

    ClassicEditor
        .create( document.querySelector( '#ans_2' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.ans2Editor = editor; } )
        .catch( error => { console.error( error ); } );

    ClassicEditor
        .create( document.querySelector( '#ans_3' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.ans3Editor = editor; } )
        .catch( error => { console.error( error ); } );

    ClassicEditor
        .create( document.querySelector( '#ans_4' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.ans4Editor = editor; } )
        .catch( error => { console.error( error ); } );

    ClassicEditor
        .create( document.querySelector( '#ques_explain' ), {
            plugins: [ SourceEditing, Essentials, Paragraph, Bold, Code, Italic, Strikethrough, Subscript, Superscript, Underline, Font, Alignment  ],
            toolbar: [ 'SourceEditing', 'bold', 'italic', 'underline', 'strikethrough', 'code', 'subscript', 'superscript', '|', 
                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'heading', '|', 
                'bulletedList', 'numberedList', 'alignment', 'undo', 'redo' ]
        } )
        .then( editor => { window.expEditor = editor; } )
        .catch( error => { console.error( error ); } );
</script>
<script>

$(document).ready(function() 
{

    $('#ques_question').summernote();
    $('#btn_submit').on('click',function(e)
    {
        e.preventDefault();
        var z =[];
        z = checkData();
        
        if(z[0] == 0)
        {
            iziToast.question({ timeout: 20000, close: false, overlay: true, displayMode: 'once', id: 'question',
                zindex: 999,  title: 'Vidhvaa Schedule Exam ', message: 'Are you sure?', position: 'center', 
                buttons: [
                    ['<button><b>YES</b></button>', function (instance, toast) {
                        
                        $('#btn_submit').prop('disabled', true);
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
            iziToast.error({ title: 'Error', balloon:true, position: 'center', message: z[1] }); 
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
        if($("#ques_order").val() == "") {
            z[0] = 1;
            z[1] = "Please Enter Order";
        }
        if($("#ques_seconds").val() == "") {
            z[0] = 1;
            z[1] = "Please Enter Seconds";
        }
        if(quesEditor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter Question";
        }
        if(ans1Editor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter First Option";
        }
        if(ans2Editor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter Second Option";
        }
        if(ans3Editor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter Third Option";
        }
        if(ans4Editor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter Fourth Option";
        }
        if(expEditor.getData() == "") {
            z[0] = 1;
            z[1] = "Please Enter Explanation Option";
        }
        return z;
    }

}); 
</script>
@stop