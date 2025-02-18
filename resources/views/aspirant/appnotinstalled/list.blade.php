@extends('layouts.aspirant')

@section('styles')  
  <link href="{{ asset('assets/css/dataTables.min.css') }}" rel="stylesheet" />
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">App Not Installed Users</h6>
</nav>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0">
        <div class="row">
          <div class="col-6 d-flex align-items-center">
            <h6 class="mb-0">Subscribed Users</h6>
          </div>
          
          @php
            $encodedPlanCode = base64_encode($planCode);
            $downloadUrl = url('/aspirant/appnotinstalled/download/' . $encodedPlanCode . '/' . $paymentStatus . '/' . $appStatus);
          @endphp

          <div class="col-6 text-end">
            <a class="btn btn-outline-success btn-sm mb-0" href="{{ $downloadUrl }}">Download Excel</a>
            <a class="btn btn-outline-primary btn-sm mb-0" href="{{ url('aspirant/plan/subscribe/view/one') }}">Back</a>
          </div>
        </div>
        <br>
      </div>

      <div class="card-body px-4 pt-2 pb-2">
        <div class="row">
          <div class="col-md-6">
            <label class="fw-bold" style="font-size: 18px;">Plan Code: {{ $planCode }}</label> <br>
            <label class="fw-bold" style="font-size: 18px;">
              Plan Name: {{ $planDetails->plan_name . ' ' . $planDetails->sub_title }}
            </label> <br>
            <input type="hidden" id="plan_code" name="plan_code" value="{{ $encodedPlanCode }}" />
            <input type="hidden" id="paymentStatus" name="paymentStatus" value="{{ $paymentStatus }}" />
            <input type="hidden" id="appStatus" name="appStatus" value="{{ $appStatus }}" />
          </div>
        </div>

        <br>

        <div class="table-responsive">
        <table id="data_table" class="table table-striped align-items-center mb-0">
          <thead>
            <tr>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">No</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Plan Name</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Plan Amount</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Payment Number</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Payment Status</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Coupon Code</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">App Status</th>
              <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center">Payment Date</th>
            </tr>
          </thead>
          <tbody id="tbl_body">
            @foreach($razorpayPayment as $index => $payment)
              <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $payment->plan_name . ' ' . $payment->sub_title }}</td>
                <td class="text-center">{{ $payment->plan_amt }}</td>
                <td class="text-center">{{ $payment->payment_no ?: $payment->enter_no }}</td>
                <td class="text-center">{{ $payment->pay_status }}</td>
                <td class="text-center">{{ $payment->coupon_code }}</td>
                <td class="text-center">{{ $payment->app_status == 0 ? 'App Not Installed' : 'App Installed' }}</td>
                <td class="text-center">{{ $payment->created_at }}</td>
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
<script src="{{ asset('assets/js/dataTables.min.js') }}"></script>

<script>
$(document).ready(function() {
  new DataTable('#data_table');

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
