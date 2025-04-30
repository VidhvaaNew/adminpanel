@extends('layouts.crm')

@section('styles')
<style>
  @media (max-width: 768px) {
    .table-responsive { overflow-x: auto; }
    .btn-sm { font-size: 12px; padding: 5px 8px; }
    .breadcrumb { flex-wrap: wrap; }
    .card-header h6 { font-size: 14px; }
    .table thead { display: none; }
    .table tbody tr {
      display: block;
      margin-bottom: 10px;
      border: 1px solid #ddd;
    }
    .table tbody td {
      display: block;
      text-align: right;
      padding-left: 50%;
      position: relative;
    }
    .table tbody td:before {
      content: attr(data-label);
      position: absolute;
      left: 10px;
      text-align: left;
      font-weight: bold;
    }
  }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a></li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Facebook Enquiry Users</h6>
</nav>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="mb-2">Facebook Enquiry Users <b>(Total: {{ count($messageDetails) }})</b></h6>
        @php
          $encodedPlanCode = base64_encode($planCode);
          $from_date_time = $from_date_time ?? 'null';
          $to_date_time = $to_date_time ?? 'null';
          $downloadUrl = url('/aspirant/facebook/enquiry/download/' . $encodedPlanCode . '/' . $from_date_time . '/' . $to_date_time . '/' . $msgData);
        @endphp
        <div class="text-end">
          <a href="{{ $downloadUrl }}" class="btn btn-outline-success btn-sm mb-2">Download Excel</a>
          <a href="{{ url('aspirant/facebook/enquiry') }}" class="btn btn-outline-primary btn-sm mb-2">Back</a>
        </div>
      </div>

      <div class="card-body px-2 pt-2 pb-2">
        <div class="table-responsive">
          <table class="table table-striped align-items-center mb-0">
            <thead>
              <tr>
                <th class="text-center">No</th>
                <th class="text-center">User Name</th>
                <th class="text-center">User Number</th>
                <th class="text-center">Status</th>
                <th class="text-center">Description</th>
                <th class="text-center">Enquiry Date</th>
                <th class="text-center">Payment Status</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($messageDetails as $index => $message)
              <tr>
                <td class="text-center" data-label="No">{{ $index + 1 }}</td>
                <td class="text-center" data-label="User Name">{{ $message->from_user_name }}</td>
                <td class="text-center" data-label="User Number">{{ $message->from_user_mobile }}</td>
                <td class="text-center" data-label="Status">
                  @php
                    $statusColors = [
                      'Attended' => 'bg-primary',
                      'Not Attended' => 'bg-warning text-dark',
                      'Not Interested' => 'bg-danger',
                      'Conversion' => 'bg-success'
                    ];
                  @endphp
                  <span class="badge {{ $statusColors[$message->status] ?? 'bg-secondary' }}">{{ $message->status }}</span>
                </td>
                <td class="text-center description-cell" data-label="Description" data-description="{{ $message->description }}">
                  {{ Str::limit($message->description, 30, '...') }}
                </td>
                <td class="text-center" data-label="Enquiry Date">{{ \Carbon\Carbon::parse($message->created_at)->format('d-m-Y H:i') }}</td>
                <td class="text-center" data-label="Payment Status">
                  <span class="badge {{ $message->payment_status == 'Subscribed' ? 'bg-success' : 'bg-danger' }}">{{ $message->payment_status }}</span>
                </td>
                <td class="text-center" data-label="Action">
                  <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal"
                    data-id="{{ $message->from_user_mobile }}" data-name="{{ $message->from_user_name }}">
                    Update
                  </button>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modals -->
@include('modals.status')
@include('modals.description')

@stop

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
  function showToast(message, type = 'success') {
    const toastEl = document.getElementById('toastMessage');
    const toastBody = document.getElementById('toastBody');

    toastBody.textContent = message;
    toastEl.classList.remove('bg-success', 'bg-danger', 'bg-warning');
    toastEl.classList.add('bg-' + type);

    const toast = new bootstrap.Toast(toastEl);
    toast.show();
  }

  $(function () {
    // Toggle new description input
    $('#descriptionSelect').on('change', function () {
      if ($(this).val() === '__new__') {
        $('#newDescriptionModal').modal('show');
        $(this).val('');
      }
    });

    // Show full description
    $('.description-cell').on('click', function () {
      $('#fullDescription').text($(this).data('description'));
      $('#descriptionModal').modal('show');
    });

    // Show update modal
    $('#statusModal').on('show.bs.modal', function (event) {
      let btn = $(event.relatedTarget);
      $('#messageId').val(btn.data('id'));
      $('#modalLabel').text('Update Status for ' + btn.data('name'));
    });

    // Submit status update
    $('#statusForm').submit(function (e) {
      e.preventDefault();

      let formData = {
        _token: '{{ csrf_token() }}',
        messageId: $('#messageId').val(),
        status: $('#status').val(),
        description: $('#descriptionSelect').val()
      };

      $.post('{{ url("/crm/enquiry/status/store") }}', formData, function (res) {
        showToast(res.message || 'Updated successfully!', 'success');
        $('#statusModal').modal('hide');
        location.reload();
      }).fail(() => showToast('Update failed!', 'danger'));
    });
  });
</script>

<!-- Bootstrap Toast Message -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
  <div id="toastMessage" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body" id="toastBody">Success message</div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
    </div>
  </div>
</div>

@stop
