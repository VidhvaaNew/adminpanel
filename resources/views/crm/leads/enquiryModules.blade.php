@extends('layouts.crm')

@section('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/izitoast/dist/css/iziToast.min.css" />
<style>
.bg-gradient-primary {
    background-image: linear-gradient(310deg, #139ea1 0%, #00c4ff 100%);
}
.header-color {
    color: #fff !important;
}
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">CRM</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Social Media Enquiry</h6>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-gradient-primary text-white py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 font-weight-bold header-color">Social Media Enquiry</h5>
        <a class="btn btn-light btn-sm" href="{{ url('crm/dashboard') }}">Back</a>
      </div>

      <div class="card-body px-4 pt-4 pb-3">
        {{-- Form Starts Here --}}
        <form id="paid_form" method="POST" action="{{ url('crm/staff/enquires') }}" autocomplete="off">
          @csrf

          <input type="hidden" class="form-control" id="dataCount" name="dataCount">

          <div class="row mb-3">
            <div class="col-md-4">
              <label for="plan_code" class="form-label">Plan Code</label>
              <select class="form-control" id="plan_code" name="plan_code">
                @foreach($Enquiries as $cat)
                  <option value="{{ $cat->plan_code }}">{{ $cat->plan_code }} - {{ $cat->plan_name }} - {{ $cat->sub_title }}</option>
                @endforeach
              </select>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label for="from_date_time" class="form-label">From Date & Time</label>
              <input type="text" class="form-control datetimepicker" id="from_date_time" name="from_date_time" placeholder="Select Date & Time">
            </div>
            <div class="col-md-4">
              <label for="to_date_time" class="form-label">To Date & Time</label>
              <input type="text" class="form-control datetimepicker" id="to_date_time" name="to_date_time" placeholder="Select Date & Time">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-md-4">
              <label for="msg_data" class="form-label">Message Data</label>
              <select class="form-control" id="msg_data" name="msg_data">
                @foreach($messageDetails as $val)
                  <option value="{{ $val->msg_data }}">{{ $val->msg_data }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-4">
              <label for="pass_word" class="form-label">Password</label>
              <input type="password" class="form-control" id="pass_word" name="pass_word" placeholder="Enter Password">
            </div>
          </div>

          {{-- Hidden Fields After First Submit --}}
          <div id="extra-fields" class="row mb-3 d-none">
            <div class="col-md-4">
              <label class="form-label">Count</label>
              <div class="form-control-plaintext fw-bold dataCount"></div>
            </div>
            <div class="col-md-4">
              <label for="limit" class="form-label">Limit</label>
              <input type="number" class="form-control" id="limit" name="limit" placeholder="Enter Limit">
            </div>
          </div>

          <hr class="my-4">

          <div class="row">
            <div class="col-md-6">
              <button type="button" class="btn btn-outline-primary w-100 btn-check-count">Check Count</button>
            </div>
            <div class="col-md-6 checkCount">
              <button type="submit" class="btn btn-outline-success w-100">Submit Enquiry</button>
            </div>
          </div>

        </form>
        {{-- Form Ends Here --}}
      </div>
    </div>
  </div>
</div>
@stop

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.2/jquery.validate.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/izitoast/dist/js/iziToast.min.js"></script>

<script>
$(document).ready(function () {
  $(".checkCount").hide();
  let extraFieldsShown = false;

  // Check Count button logic
  $(".btn-check-count").on('click', function () {
    if (!$("#paid_form").valid()) return;

    const formData = new FormData($("#paid_form")[0]);
    formData.append('_token', "{{ csrf_token() }}");

    $.ajax({
      url: "{{ url('/crm/get/userCount') }}",
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      success: function (response) {
        $(".dataCount").html("<span class='badge bg-primary'>" + response.dataCount + "</span>");
        $("#dataCount").val(response.dataCount);
        $(".checkCount").show();
        $("#extra-fields").removeClass('d-none').hide().slideDown();
        extraFieldsShown = true;
        iziToast.success({ message: 'Count fetched successfully!', position: 'topRight' });
      },
      error: function () {
        iziToast.error({ message: 'Error fetching count.', position: 'topRight' });
      }
    });
  });

  // Submit with confirmation
  $("#paid_form").validate({
    rules: {
      pass_word: "required"
    },
    messages: {
      pass_word: "Password is required"
    },
    submitHandler: function (form) {
      iziToast.question({
        timeout: 20000,
        close: false,
        overlay: true,
        displayMode: 'once',
        id: 'question',
        zindex: 999,
        title: 'Confirmation',
        message: 'Are you sure you want to submit?',
        position: 'center',
        buttons: [
          [
            '<button><b>YES</b></button>',
            function (instance, toast) {
              instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
              form.submit();
            },
            true
          ],
          [
            '<button>NO</button>',
            function (instance, toast) {
              instance.hide({ transitionOut: 'fadeOut' }, toast, 'button');
            }
          ]
        ]
      });

      return false;
    }
  });

  // Date picker init
  flatpickr(".datetimepicker", {
    enableTime: true,
    dateFormat: "Y-m-d H:i:S",
    time_24hr: true,
    altInput: true,
    altFormat: "F j, Y - h:i K",
    allowInput: true,
    defaultDate: new Date(),
    minuteIncrement: 1,
    locale: { firstDayOfWeek: 1 }
  });
});
</script>
@stop
