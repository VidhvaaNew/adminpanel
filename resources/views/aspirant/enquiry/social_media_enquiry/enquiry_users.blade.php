@extends('layouts.aspirant')

@section('styles')
<style>
  .table th, .table td {
    text-align: center;
  }
  .table .badge {
    font-size: 12px;
  }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Enquiry Users</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Enquiry Users</h6>
</nav>
@stop

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h6 class="mb-0">Enquiry Users <b>(Total: {{ count($messageDetails) }})</b></h6>
  </div>
  
  <div class="card-body">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>User Name</th>
          <th>User Number</th>
          <th>Status</th>
          <th>Enquiry Date</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($messageDetails as $index => $message)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $message->from_user_name }}</td>
            <td>{{ $message->from_user_mobile }}</td>
            <td>
              <span class="badge {{ $message->status == 'Attended' ? 'bg-primary' : 'bg-secondary' }}">
                {{ $message->status }}
              </span>
            </td>
            <td>{{ \Carbon\Carbon::parse($message->created_at)->format('d-m-Y H:i') }}</td>
            <td>
              <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal" data-id="{{ $message->from_user_mobile }}">Update</button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@stop
