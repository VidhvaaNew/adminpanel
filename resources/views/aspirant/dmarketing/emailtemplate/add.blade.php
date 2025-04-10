@extends('layouts.aspirant')

@section('styles')  
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css">
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Email Template</h6>
</nav>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header pb-0">
                <h6>{{ isset($template) ? 'Edit' : 'Add' }} Email Template</h6>
            </div>
            <div class="card-body">
                <form action="{{ isset($template) ? url('aspirant/digital/email/template/update/'.$template->id) : url('aspirant/digital/email/template/create') }}" 
                      method="POST" id="email_template_form">
                    @csrf
                    @if(isset($template))
                        @method('PUT')
                    @endif
                    
                    <div class="mb-3">
                        <label>Template Name</label>
                        <input type="text" name="template_name" class="form-control" 
                               value="{{ isset($template) ? $template->template_name : old('template_name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Subject</label>
                        <input type="text" name="subject" class="form-control" 
                               value="{{ isset($template) ? $template->subject : old('subject') }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Email Body</label>
                        <textarea name="html_template" id="html_template" class="form-control" rows="10" cols="80"
                            oninput="updatePreview()">{{ isset($template) ? $template->html_template : old('html_template') }}</textarea>
                    </div>
                    
                    <!-- Preview Section -->
                   

                    <button type="submit" class="btn btn-{{ isset($template) ? 'primary' : 'success' }}">
                        {{ isset($template) ? 'Update' : 'Save' }} Template
                    </button>

                    <a href="{{ url('aspirant/digital/dashboard') }}" class="btn btn-secondary">Back</a>

                     <div class="mb-3">
                        <label>Live Preview</label>
                        <div id="preview" class="border p-3" style="min-height: 150px; border: 1px solid #ccc;"></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
{{-- CKEditor 4 Free --}}
<script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
<script>
 function updatePreview() {
        let content = document.getElementById("html_template").value;
        document.getElementById("preview").innerHTML = content;
    }


    document.addEventListener("DOMContentLoaded", function() {
        updatePreview();
    });
</script>
@stop

