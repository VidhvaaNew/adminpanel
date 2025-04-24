@extends('layouts.aspirant')
@section('styles')  
    
@stop
@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Plan Advertisement</h6>
</nav>
@stop
@section('content')
<div class="row">
        <div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <div class="row">
                <div class="col-6 d-flex align-items-center">
                  <h6 class="mb-0">Plan Advertisement</h6>
                </div>
                <div class="col-6 text-end">
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/detail/view')}}">Back</a>
                  <a class="btn btn-outline-primary btn-sm mb-0" href ="{{url('aspirant/plan/dashboard')}}">Dashboard</a>
                </div>
              </div>
            </div>
            <div class="card-body px-4 pt-2 pb-2">
              <form role="form" method = "POST" action = "{{url('aspirant/plan/ad/entry/two')}}" enctype="multipart/form-data">
                <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                <input type="hidden" name="code" value="{{ $code }}"> 
                <div class="row">
                    <div class="col-4">
                        <label>Plan Code</label>
                        <div class="mb-3">
                          <select class="form-control" id= "plan_code" name = "plan_code">
                              @foreach($planDetails as $plan)
                                @if($plan->plan_code == $planCode)
                                  <option value = '{{$plan->plan_code}}' selected>{{$plan->plan_code}} - {{$plan->plan_name}} - {{$plan->plan_amount}} </option>
                                @elese
                                  <option value = '{{$plan->plan_code}}'>{{$plan->plan_code}} - {{$plan->plan_name}} - {{$plan->plan_amount}} </option>
                                @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Language</label>
                        <div class="mb-3">
                          <select class="form-control" id= "ln_code" name = "ln_code">
                              @foreach($languages as $lan)
                                @if($lan->ln_code == "LN02")
                                  <option value = '{{$lan->ln_code}}' selected>{{$lan->ln_code}} - {{$lan->ln_name}}</option>
                                @elese
                                  <option value = '{{$lan->ln_code}}'>{{$lan->ln_code}} - {{$lan->ln_name}}</option>
                                @endif
                              @endforeach
                          </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Plan Image Upload</label>
                        <div class="mb-3">
                          <input type="file" class="form-control form-control-user" id="new_image_1" name="new_image_1" >
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4">
                        <label>Plan Instruction Upload</label>
                        <div class="mb-3">
                          <input type="file" class="form-control form-control-user" id="new_image_2" name="new_image_2" >
                        </div>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                         <button type="submit" class="btn btn-outline-info text-info text-gradient font-weight-bold">Submit</button>
                    </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
 

@stop
@section('scripts')
<script>
$(document).ready(function() 
{
  

 
}); 
</script>
@stop