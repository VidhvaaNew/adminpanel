@extends('layouts.aspirant')

@section('styles')  

@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  @if($paymentStatus == 1)
  <h6 class="font-weight-bolder mb-0">App installed But User Un-Paid</h6>
  @else
  <h6 class="font-weight-bolder mb-0">App installed User Paid</h6>
  @endif
</nav>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="row">
          <div class="col-6 d-flex align-items-center">
            @if($paymentStatus == 1)
            <h6 class="mb-0">App installed But User Un-Paid </h6>
            @else
            <h6 class="mb-0">App installed User Paid </h6>
            @endif
          </div>
          
          @php
            $encodedPlanCode = base64_encode($planCode);
            $from_date_time = $from_date_time ?? 'null'; // If $date is not set or is null, use 'null' as the value
            $to_date_time   = $to_date_time ?? 'null';
            $downloadUrl = url('/aspirant/app/installed/download/' . $encodedPlanCode . '/' . $paymentStatus . '/' . $from_date_time . '/' . $to_date_time);
          @endphp

          <div class="col-6 text-end">
            <a class="btn btn-outline-success btn-sm mb-0" href="{{ $downloadUrl }}">Download Excel</a>
            @if($type == 'support')
            <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/app/installed/users') }}?type={{$type}}">Back</a>
            @else
            <a class="btn btn-outline-primary btn-sm mb-0" href ="{{ url('aspirant/app/installed/users') }}?type={{$type}}">Back</a>
            @endif
          </div>
        </div>
        <br>
      </div>

      <div class="card-body px-4 pt-2 pb-2">
        <div class="row">
          <div class="col-md-6">
            <label class="fw-bold" style="font-size: 18px;">Plan Code: {{ $planCode }}</label> <br>
            <label class="fw-bold" style="font-size: 18px;">Plan Name: {{ $planDetails->plan_name . ' ' . $planDetails->sub_title }}</label> <br>
            <label class="fw-bold" style="font-size: 18px;"><b>Total Users: {{ $totalCount }}</b></label> <br>
            <input type="hidden" id="plan_code" name="plan_code" value="{{ $encodedPlanCode }}" />
            <input type="hidden" id="paymentStatus" name="paymentStatus" value="{{ $paymentStatus }}" />
          </div>
        </div>

        <br>

        <div class="table-responsive">
        <table id="data_table" class="table table-striped align-items-center mb-0">
          <thead>
            <tr>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">No</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">User Name</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">User Mobile</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">App Installed Date</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Payment Date</th>
            </tr>
          </thead>
          <tbody id="tbl_body">
            @foreach($userPaymentDetails as $index => $users)
              <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $users->user_name}}</td>
                <td class="text-center">{{ $users->user_mobile }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($users->created_at)->format('d-m-Y h:i A') }}</td>
                <td class="text-center">{{ $users->payment_date ? \Carbon\Carbon::parse($users->payment_date)->format('d-m-Y h:i A') : '' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      </div> 
    </div>
  </div>
</div>
@stop

@section('scripts')

<script>
$(document).ready(function() {


  $('#tbl_body').on('click', 'button', function(e) {
    e.preventDefault();
    
    let buttonId = this.id;
    let planCode = $('#plan_code').val();
    let examCode = $('#exam_code').val(); // Ensure this exists in your form
    let codeParts = buttonId.split("view_");

    if (codeParts.length > 1) {
      let code = codeParts[1];
      let redirectUrl = "{{ url('/') }}/aspirant/schedule/result/individual/" + planCode + "/" + examCode + "/" + code;
      window.location.href = redirectUrl;
    }
  });
});
</script>
@stop
