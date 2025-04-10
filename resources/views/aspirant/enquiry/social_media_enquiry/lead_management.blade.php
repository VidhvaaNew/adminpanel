@extends('layouts.aspirant')

@section('styles')
<style>
  .table th, .table td {
    text-align: center;
  }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Lead Management</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Lead Management</h6>
</nav>
@stop

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h6 class="mb-0">Lead Management</h6>
  </div>
  
  <div class="card-body">
    <table class="table table-striped">
      <thead>
        <tr>
          <th>No</th>
          <th>Lead Name</th>
          <th>Lead Status</th>
          <th>Contact Info</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($leads as $index => $lead)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $lead->name }}</td>
            <td>
              <span class="badge {{ $lead->status == 'Interested' ? 'bg-success' : 'bg-warning' }}">
                {{ $lead->status }}
              </span>
            </td>
            <td>{{ $lead->contact }}</td>
            <td>
              <button class="btn btn-primary btn-sm">Update Status</button>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@stop
