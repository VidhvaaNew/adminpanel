@extends('layouts.aspirant')

@section('styles')  
  <link href="{{ asset('assets/css/dataTables.min.css') }}" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .description-cell {
      max-width: 150px;
      overflow: hidden;
      white-space: nowrap;
      text-overflow: ellipsis;
      cursor: pointer;
      color: blue;
      text-decoration: underline;
    }
  </style>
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
          

          @php
            $encodedPlanCode = base64_encode($planCode);
            $from_date_time = $from_date_time ?? 'null';
            $to_date_time = $to_date_time ?? 'null';
            $msgData = $msgData;
            $downloadUrl = url('/aspirant/facebook/enquiry/download/' . $encodedPlanCode . '/' . $from_date_time . '/' . $to_date_time . '/'. $msgData);
          @endphp

          <a href="{{ $downloadUrl }}" class="btn btn-success btn-sm">
            <i class="fas fa-file-excel"></i> Download Excel
          </a>
        </div>
      </div>

      <div class="card-body px-4 pt-2 pb-2">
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
                  <td class="text-center">{{ $index + 1 }}</td>
                  <td class="text-center">{{ $message->from_user_name }}</td>
                  <td class="text-center">{{ $message->from_user_mobile }}</td>
                  <td class="text-center">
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
                  <td class="text-center description-cell" data-description="{{ $message->description }}">
                    {{ Str::limit($message->description, 30, '...') }}
                  </td>
                  <td class="text-center">{{ \Carbon\Carbon::parse($message->created_at)->format('d-m-Y H:i') }}</td> 
                  <td class="text-center">
                    <span class="badge {{ @$message->payment_status == 'Subscribed' ? 'bg-success' : 'bg-danger' }}">
                      {{ $message->payment_status }}
                    </span>
                  </td>
                  <td class="text-center">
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

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Update Status</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="statusForm">
          <input type="hidden" id="messageId" name="messageId">
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" id="status" name="status" required>
              <option value="Attended">Attended</option>
              <option value="Not Attended">Not Attended</option>
              <option value="Not Interested">Not Interested</option>
              <option value="Conversion">Conversion</option>
            </select>
          </div>
          <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="descriptionModalLabel">Full Description</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id="fullDescription"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
