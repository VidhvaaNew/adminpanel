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
                <div class="row">
                    <div class="col-6 d-flex align-items-center">
                        <h6 class="mb-0">Email Template</h6>
                    </div>
                    <div class="col-6 text-end">
                        <a class="btn btn-outline-danger btn-sm mb-0" href ="{{ url('aspirant/digital/email/template/add') }}">New Template</a>
                        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/digital/dashboard') }}">Back</a>
                    </div>
                </div>
                <br>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
                <table class="table table-striped align-items-center mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Template</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="tbl_body">
                        @foreach($data as $key => $value)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $value->template_name }}</td>
                            <td>{{ $value->subject }}</td>
                            <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d-m-Y h:i A') }}</td>
                            <td>
                                @if($value->status == 1)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-danger">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-secondary dropdown-toggle" type="button" id="actionDropdown{{ $key }}" data-bs-toggle="dropdown">
                                        Actions
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ url('aspirant/digital/email/template/edit/' . $value->id) }}">Edit</a></li>
                                        <li><a class="dropdown-item text-danger delete-template" href="javascript:void(0);" data-id="{{ $value->id }}">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    @if(session('success'))
        iziToast.success({
            title: 'Success',
            message: "{{ session('success') }}",
            position: 'topRight'
        });
    @endif

    @if(session('error'))
        iziToast.error({
            title: 'Error',
            message: "{{ session('error') }}",
            position: 'topRight'
        });
    @endif

    $(".delete-template").click(function() {
        var templateId = $(this).data('id');
        iziToast.question({
            timeout: 20000,
            overlay: true,
            displayMode: 'once',
            title: 'Delete Template',
            message: 'Are you sure you want to delete this template?',
            position: 'center',
            buttons: [
                ['<button><b>YES</b></button>', function (instance, toast) {
                    $.ajax({
                        url: "{{ url('aspirant/digital/email/template/delete') }}/" + templateId,
                        type: "POST",
                        data: { _token: "{{ csrf_token() }}" },
                        success: function(response) {
                            iziToast.success({ title: 'Deleted', message: 'Template deleted successfully!', position: 'topRight' });
                            location.reload();
                        },
                        error: function() {
                            iziToast.error({ title: 'Error', message: 'Failed to delete template!', position: 'topRight' });
                        }
                    });
                }, true],
                ['<button>NO</button>', function (instance, toast) { instance.hide({ transitionOut: 'fadeOut' }, toast, 'button'); }]
            ]
        });
    });
});
</script>
@stop

