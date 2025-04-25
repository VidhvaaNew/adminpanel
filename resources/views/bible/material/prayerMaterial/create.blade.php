@extends('layouts.bible')

@section('styles')
<style>
    .form-container {
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: 600;
    }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Jesus: The Messenger</a></li>
        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Bible</li>
    </ol>
    <h6 class="font-weight-bolder mb-0">Add Prayer Material</h6>
</nav>
@stop

@section('content')

{{-- Toast Messages --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;">
    @if (session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-lg-10 mx-auto"> {{-- Enlarged width from col-lg-6 to col-lg-10 --}}
        <div class="form-container">
            <form action="{{ url('bible/prayer/material/storeUpdate') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="editId" value="{{ @$edit->id }}" />

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" name="title" id="title" value="{{ @$edit->title }}" required>
                </div>

                <div class="mb-3">
                    <label for="back_color" class="form-label">Background Color</label>
                    <input type="text" class="form-control" name="back_color" id="back_color" value="{{ @$edit->bg_color }}" required>
                </div>

                <div class="mb-3">
                    <label for="pdf" class="form-label">Upload PDF</label>
                    <input type="file" class="form-control" name="pdf" id="pdf" accept="application/pdf">
                    @if(@$edit->pdf_url)
                        <a href="{{ @$edit->pdf_url }}" target="_blank" class="d-block mt-2">View Existing PDF</a>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-control" required>
                        <option value="" disabled selected>Select status</option>
                        <option value="1" {{ @$edit->status == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ @$edit->status == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" value="" required>
                </div>

                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ url('bible/dashboard/material') }}" class="btn btn-secondary ms-2">Cancel</a>
            </form>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toastElements = document.querySelectorAll('.toast');
        toastElements.forEach(function(toastEl) {
            var toast = new bootstrap.Toast(toastEl);
            toast.show();
        });
    });
</script>
@stop
