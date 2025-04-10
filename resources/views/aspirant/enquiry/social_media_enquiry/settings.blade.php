@extends('layouts.aspirant')

@section('styles')
<style>
  .form-control {
    width: 80%;
    margin: 0 auto;
  }
  .form-group {
    margin-bottom: 15px;
  }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Settings</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Settings</h6>
</nav>
@stop

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h6 class="mb-0">CRM Settings</h6>
  </div>
  
  <div class="card-body">
    <form action="{{ url('/aspirant/settings/update') }}" method="POST">
      @csrf
      <div class="form-group">
        <label for="siteName">Site Name</label>
        <input type="text" class="form-control" id="siteName" name="site_name" value="{{ $settings->site_name }}" required>
      </div>
      <div class="form-group">
        <label for="email">Support Email</label>
        <input type="email" class="form-control" id="email" name="support_email" value="{{ $settings->support_email }}" required>
      </div>
      <div class="form-group">
        <button type="submit" class="btn btn-success btn-sm">Save Changes</button>
      </div>
    </form>
  </div>
</div>
@stop
