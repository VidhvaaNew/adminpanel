@extends('layouts.aspirant')
@section('styles')

@stop
@section('content-nav')
<nav aria-label="breadcrumb">
<ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
  <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
  <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
</ol>
<h6 class="font-weight-bolder mb-0">Digital Marketing</h6>
</nav>
@stop
@section('content')
<div class="row">
<div class="col-12">
<div class="card mb-4">

  <div class="card-header pb-0">
    <div class="row">
      <div class="col-6 d-flex align-items-center">
        <h6 class="mb-0">User Enquiry</h6>
      </div>
      <div class="col-6 text-end">
        <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/digital/dashboard')}}">Back</a>
      </div>
    </div>
  </div>
  <div class="card-body px-4 pt-2 pb-2">
    <form role="form" id="paid_form" method = "GET" action = "{{url('digital/user/check-result')}}">
    <div class="row">
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
            <label>Plan Name</label>
            <div class="mb-3">
             <select class="form-control" id= "plan_code" name = "plan_code">
                <option value = ''>-----Select Plan-----</option>
                @foreach ($plans as $plan)
                <option value = '{{ $plan->plan_code }}'>{{ $plan->plan_name }}</option>
                @endforeach
              </select>
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
            <label>Password</label>
            <div class="mb-3">
              <input type = "password" class="form-control" id= "user_pwd" name = "user_pwd" />
            </div>
        </div>
        <div class="col-12 col-sm-12 col-md-3 col-lg-3">
          <br>
           <button type="submit" class="btn btn-primary font-weight-bold">Get Details</button>

        </div>
    </div>

</form>
  </div>

</div>
</div>
</div>


@stop
@section('scripts')

@stop