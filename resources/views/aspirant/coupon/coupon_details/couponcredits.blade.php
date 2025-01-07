@extends('layouts.aspirant')

@section('styles')
<style>
  /* Table Styles */
.table th, .table td {
  vertical-align: middle;
  text-align: center;
  padding: 1rem; /* Increased padding for more height */
  line-height: 1.5; /* Adjust line-height for better spacing */
}

.table tbody tr {
  height: 3rem; /* Set a minimum height for rows */
}

.table tbody tr:hover {
  background-color: #f1f1f1;
  cursor: pointer;
}

  /* Primary Colors */
  :root {
    --primary-color: #EB4787; /* Dark Pink */
    --hover-color: #ebcf6b; /* Slightly darker yellow on hover */
    --text-light: #fff;
    --text-dark: #333;
  }

  .bg-primary {
    background-color: #ebcf6b !important;
  }

  /* Global Styles */
  body {
    background-color: #f8f9fa;
    font-family: 'Roboto', sans-serif;
  }

  .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  .card-header {
    border-radius: 10px 10px 0 0;
    background-color: var(--primary-color);
    color: var(--text-light);
    font-size: 1.25rem;
    font-weight: bold;
    padding: 1rem;
  }

  /* Tabs Styles */
  .nav-tabs {
    border-bottom: none;
  }

  .nav-tabs .nav-link {
    color: var(--text-dark);
    font-weight: 500;
    border-radius: 5px 5px 0 0;
    border: none;
  }

  .nav-tabs .nav-link.active {
    color: var(--text-light);
    background-color: var(--primary-color);
    border: none;
    font-weight: bold;
  }

  /* Table Styles */
  .table {
    margin-bottom: 0;
  }

  .table th, .table td {
    vertical-align: middle;
    text-align: center;
  }

  .table-header {
    background-color: var(--primary-color);
    color: var(--text-light);
  }

  .table tbody tr:hover {
    background-color: #f1f1f1;
    cursor: pointer;
  }

  /* Button Styles */
  .btn-action {
    background-color: var(--primary-color);
    color: var(--text-light);
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 5px;
    transition: 0.3s ease-in-out;
  }

  .btn-action:hover {
    background-color: var(--hover-color);
    color: var(--text-dark);
  }

  /* Pagination */
  .pagination {
    justify-content: center;
  }

  .pagination .page-link {
    color: var(--primary-color);
    transition: 0.3s ease;
  }

  .pagination .page-link:hover {
    background-color: var(--primary-color);
    color: var(--text-light);
  }

  /* Modal */
  .modal-content {
    border-radius: 10px;
    padding: 20px;
  }

  .modal-header {
    background-color: var(--primary-color);
    color: var(--text-light);
    border-radius: 10px 10px 0 0;
    padding: 1rem;
  }

  .modal-title {
    font-size: 1.25rem;
    font-weight: bold;
  }

  /* Toast */
  .toast-success {
    background-color: var(--primary-color) !important;
    font-weight: bold;
  }

  .toast-error {
    background-color: #f44336 !important; /* Red for error */
    font-weight: bold;
  }

  /* Styling for the image inside the modal */
  #imagePreview img {
    max-width: 100%;
    height: auto;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    margin-top: 10px;
  }

  /* For the larger preview modal */
  .preview-modal img {
    max-width: 90%;
    max-height: 80vh;
    margin: auto;
    display: block;
  }

/* Style the toggle switch */
.form-check-input {
  width: 3rem;
  height: 1.5rem;
  background-color: #e0e0e0; /* Default background */
  border: 1px solid #ccc;
  transition: background-color 0.3s ease, border-color 0.3s ease;
}

.form-check-input:checked {
  background-color: #ff5e78; /* Rose color for active state */
  border-color: #ff5e78;
}

.form-check-input:focus {
  box-shadow: 0 0 0 0.25rem rgba(255, 94, 120, 0.25);
}
  .btn-action {
    padding: 10px 20px; /* Adjust padding */
    font-size: 16px;   /* Adjust font size */
  }



</style>
@stop

@section('content')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header text-white bg-primary">
        <h5 class="mb-0">User Coupon Credits</h5>
      </div>
      <div class="card-body">
        <!-- Tabs -->
         <ul class="nav nav-tabs justify-content-start" id="userTabs" role="tablist">
           <li class="nav-item" role="presentation">
             <button class="nav-link active" id="amount-not-sent-tab" data-bs-toggle="tab" data-bs-target="#amount-not-sent" type="button" role="tab" aria-controls="amount-not-sent" aria-selected="true">
               PENDING USERS
             </button>
           </li>
           <li class="nav-item" role="presentation">
             <button class="nav-link" id="amount-sent-tab" data-bs-toggle="tab" data-bs-target="#amount-sent" type="button" role="tab" aria-controls="amount-sent" aria-selected="false">
               SENT USERS
             </button>
           </li>
         </ul>
         
         <div class="d-flex justify-content-end mb-3 not-sent">
           <a href="{{ route('export.users', 'not-sent') }}" class="btn btn-action" id="not-sent-report-btn">NOT-SENT EXCEL REPORT</a>
         </div>
         
         <div class="d-flex justify-content-end mb-3 sent d-none">
           <a href="{{ route('export.users', 'sent') }}" class="btn btn-action" id="sent-report-btn">SENT EXCEL REPORT</a>
         </div>


        <div class="tab-content mt-3" id="userTabsContent">
          <!-- Pending Users Tab -->
          <div class="tab-pane fade show active" id="amount-not-sent" role="tabpanel" aria-labelledby="amount-not-sent-tab">
            <div class="table-responsive">
              <input type="hidden" id="paymentType" name="paymentType">
              <table class="table table-bordered table-striped align-items-center">
                <thead class="table-header">
                  <tr>
                    <th>#</th>
                    <th>User Name</th>
                    <th>Mobile Number</th>
                    <th>Referral Code</th>
                    <th>Pending Amount</th>
                    <th>Amount Earned</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($amountNotSentUsers ?? [] as $index => $user)
                 
                  <tr>
                    <td>{{ $index + 1 + (($amountNotSentUsers->currentPage() - 1) * $amountNotSentUsers->perPage()) }}</td>
                    <td>
                    <a href="{{ route('user.details', ['user_id' => $user->user_code]) }}" class="text-decoration-none text-primary">
                         {{ $user->user_name }}
                    </a></td>
                    <td>{{ $user->user_mobile }}</td>
                    <td>{{ $user->referal_coupon }}</td>
                    <td>₹{{ number_format($user->pendingAmount, 2) }}</td>
                    <td>₹{{ number_format($user->amount_earned, 2) }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
             
            </div>
          </div>

          <!-- Sent Users Tab -->
          <div class="tab-pane fade" id="amount-sent" role="tabpanel" aria-labelledby="amount-sent-tab">
            <div class="table-responsive">
              <table class="table table-bordered table-striped align-items-center">
                <thead class="table-header">
                  <tr>
                    <th>#</th>
                    <th>User Name</th>
                    <th>Mobile Number</th>
                    <th>Referral Code</th>
                    <th>Pending Amount</th>
                    <th>Amount Earned</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($amountSentUsers ?? [] as $index => $user)
                  <tr>
                    <td>{{ $index + 1 + (($amountSentUsers->currentPage() - 1) * $amountSentUsers->perPage()) }}</td>
                    <td> <a href="{{ route('user.details', ['user_id' => $user->user_code]) }}" class="text-decoration-none text-primary">
                         {{ $user->user_name }}
                    </a></td>
                    <td>{{ $user->user_mobile }}</td>
                    <td>{{ $user->referal_coupon }}</td>
                    <td>₹{{ number_format($user->pendingAmount, 2) }}</td>
                    <td>₹{{ number_format($user->amount_earned, 2) }}</td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
             
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Image Preview -->
<div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-labelledby="imagePreviewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content preview-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="imagePreviewModalLabel">Image Preview</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="mb-3" id="imagePreviewContainer">
        <div id="imagePreview" class="text-center"> 
          <!-- Image will be shown here -->
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Modal for Sending Amount -->
<div class="modal fade" id="sendAmountModal" tabindex="-1" aria-labelledby="sendAmountModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sendAmountModalLabel">Send Amount</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="sendAmountForm">
          <!-- Upload Image -->
          <div class="mb-3">
            <label for="paymentImage" class="form-label">Upload Image</label>
            <input type="file" class="form-control" id="paymentImage" name="paymentImage" accept="image/*">
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"></textarea>
          </div>

          <!-- Multiple Payment Toggle -->
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="multiplePayment" name="multiplePayment">
            <label class="form-check-label" for="multiplePayment">Multiple Payment</label>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-action" id="sendAmountBtn">Send Amount</button>
      </div>
    </div>
  </div>
</div>


@stop

<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- Include Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Include Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@section('scripts')
<script>
$(document).ready(function() {
  
    // On tab click, toggle the visibility of buttons
    $('#amount-not-sent-tab').on('click', function () {
      $('.not-sent').removeClass('d-none'); // Show "NOT-SENT" button
      $('.sent').addClass('d-none'); // Hide "SENT" button
    });

    $('#amount-sent-tab').on('click', function () {
      $('.sent').removeClass('d-none'); // Show "SENT" button
      $('.not-sent').addClass('d-none'); // Hide "NOT-SENT" button
    });


  // Toastr configuration
  toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-top-right",
    timeOut: "5000",
    extendedTimeOut: "1000"
  };

  // Handle image click event for preview
  $('table').on('click', 'img[data-bs-target="#imagePreviewModal"]', function() {
    const imageUrl = $(this).data('image');
    $('#imagePreview').html(
      `<img src="${imageUrl}" alt="Payment Image" class="img-fluid" style="max-width: 100%; height: auto;">`
    );
  });

  let selectedUserId;

  // Open the modal and set user ID
  $('#sendAmountModal').on('show.bs.modal', function(event) {
    $('#description').val('');
    $('#paymentImage').val('');
    $('#imagePreview').html(''); // Clear previous image preview

    const button = $(event.relatedTarget);
    selectedUserId = button.data('user-id');
    const userImage = button.data('image-url');
    const userDescription = button.data('description');
    $('#paymentType').val(button.data('id'));

    // Populate the image and description fields if available
    if (userImage) {
      $('#imagePreview').html(
        `<img src="${userImage}" alt="Payment Image" class="img-fluid" style="max-width: 100%; height: auto;">`
      );
    }
    if (userDescription) {
      $('#description').val(userDescription);
    }
  });

  // Handle form submission for sending amount
  $('#sendAmountBtn').click(function() {
    const formData = new FormData($('#sendAmountForm')[0]);
    const paymentType = $('#paymentType').val();
    formData.append('userId', selectedUserId);
    formData.append('paymentType', paymentType);
    formData.append('_token', "{{ csrf_token() }}");

    $.ajax({
      url: "{{ url('/aspirant/change/amount/status') }}",
      method: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function(response) {
        toastr.success(response.Message, 'Success');
        location.reload(); // Reload the page to update the user list
      },
      error: function(err) {
        toastr.error('Error sending the amount. Please try again.', 'Error');
      }
    });

    $('#sendAmountModal').modal('hide');
  });

  // Image upload preview
  $('#paymentImage').change(function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(event) {
        $('#imagePreview').html(
          `<img src="${event.target.result}" alt="Uploaded Image" class="img-fluid" style="max-width: 100%; height: auto;">`
        );
      };
      reader.readAsDataURL(file);
    }
  });
});
</script>
@stop

