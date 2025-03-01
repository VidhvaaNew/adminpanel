@extends('layouts.aspirant')

@section('styles')  
<style>
  @media (max-width: 768px) {
    .table-responsive {
      overflow-x: auto;
    }
    .btn-sm {
      font-size: 12px;
      padding: 5px 8px;
    }
    .breadcrumb {
      flex-wrap: wrap;
    }
    .card-header h6 {
      font-size: 14px;
    }
    .table thead {
      display: none;
    }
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
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Aspirant</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Facebook Enquiry Users</h6>
</nav>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-header pb-0 d-flex justify-content-between align-items-center">
        <h6 class="mb-0">Facebook Enquiry Users <b>(Total: {{ count($messageDetails) }})</b></h6>
        <div class="d-flex">
           @if($type == 'support')
            <a href="{{ url('aspirant/facebook/enquiry') }}?type={{$type}}" class="btn btn-outline-secondary btn-sm me-2"><i class="fas fa-arrow-left"></i> Back</a>
            @else
            <a href="{{ url('aspirant/facebook/enquiry') }}?type={{$type}}" class="btn btn-outline-secondary btn-sm me-2"><i class="fas fa-arrow-left"></i> Back</a>
            @endif
          
      <div class="card-header pb-0 d-flex justify-content-between align-items-center flex-wrap">
        <h6 class="mb-2">Facebook Enquiry Users <b>(Total: {{ count($messageDetails) }})</b></h6>
        
        @php
          $encodedPlanCode = base64_encode($planCode);
          $from_date_time = $from_date_time ?? 'null';
          $to_date_time = $to_date_time ?? 'null';
          $downloadUrl = url('/aspirant/facebook/enquiry/download/' . $encodedPlanCode . '/' . $from_date_time . '/' . $to_date_time . '/'. $msgData);
        @endphp

        <div class="text-end">
          <a href="{{ $downloadUrl }}" class="btn btn-outline-success btn-sm mb-2">Download Excel</a>
          <a href="{{ url('aspirant/facebook/enquiry') }}?type={{$type}}" class="btn btn-outline-primary btn-sm mb-2">Back</a>
        </div>
      </div>

      <div class="card-body px-2 pt-2 pb-2">
        <div class="table-responsive">
          <table id="data_table" class="table table-striped align-items-center mb-0">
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
            <tbody id="tbl_body">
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
                    <span class="badge {{ $statusColors[$message->status] ?? 'bg-secondary' }}">
                      {{ $message->status }}
                    </span>
                  </td>
                  <td class="text-center description-cell" data-label="Description" data-description="{{ $message->description }}">
                    {{ Str::limit($message->description, 30, '...') }}
                  </td>
                  <td class="text-center" data-label="Enquiry Date">{{ \Carbon\Carbon::parse($message->created_at)->format('d-m-Y H:i') }}</td> 
                  <td class="text-center" data-label="Payment Status">
                    <span class="badge {{ @$message->payment_status == 'Subscribed' ? 'bg-success' : 'bg-danger' }}">
                      {{ $message->payment_status }}
                    </span>
                  </td>
                  <td class="text-center" data-label="Action">
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#statusModal" 
                      data-id="{{ $message->from_user_mobile }}" 
                      data-name="{{ $message->from_user_name }}">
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
@stop

@section('scripts')
<script>
$(document).ready(function() {
  // Show Full Description in Modal
  $('.description-cell').click(function() {
    let fullDescription = $(this).data('description');
    $('#fullDescription').text(fullDescription);
    $('#descriptionModal').modal('show');
  });

  // Show Status Update Modal
  $('#statusModal').on('show.bs.modal', function(event) {
    let button = $(event.relatedTarget);
    let messageId = button.data('id');
    let userName = button.data('name');
    
    $('#modalLabel').text('Update Status for ' + userName);
    $('#messageId').val(messageId);
  });

  // Submit Status Form
  $('#statusForm').submit(function(e) {
    e.preventDefault();
    let formData = $(this).serialize();
    
    $.ajax({
      url: "{{ url('/aspirant/facebook/enquiry/update-status') }}",
      type: 'POST',
      data: formData,
      success: function(response) {
        alert('Status Updated Successfully!');
        $('#statusModal').modal('hide');
        location.reload();
      },
      error: function() {
        alert('Error updating status.');
      }
    });
  });
});
</script>
@stop
