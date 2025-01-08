@extends('layouts.aspirant')

@section('styles')
<style>
  .alert-info {
    color: #ffffff;
    background-color: #d1f3fa;
    border-color: #b9ecf8;
  }

  .badge-success {
    color: #34a806;
  }

  .badge-warning {
    color: #f10808;
  }

  .text-success {
    color: #0ab9a9 !important;
  }

  .modal-header {
    background: linear-gradient(to right, #02c6f3, #2152ff);
    color: #ffffff;
  }

  .card {
    margin: 0 auto; /* Center the card horizontally */
    max-width: 90%; /* Limit the maximum width */
    width: 100%; /* Ensure full width on smaller screens */
  }

  .card-body {
    padding: 30px;
  }

  .table-responsive {
    overflow-x: auto;
  }

  .table thead {
    background-color: #f8f9fa;
    color: #343a40;
  }

  .table th,
  .table td {
    text-align: center;
    vertical-align: middle;
  }

  /* Styling for image preview in modal */
  #imagePreview img {
    max-width: 100%;
    height: auto;
    border-radius: 5px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  }

  .preview-modal img {
    max-width: 90%;
    max-height: 80vh;
    margin: auto;
    display: block;
  }

  .modal-title {
    color: #ffffff;
  }

  .toast-success {
    background-color: var(--primary-color) !important;
    font-weight: bold;
  }

  .toast-error {
    background-color: #f44336 !important;
    font-weight: bold;
  }

  
  /* Responsiveness for smaller devices */
  @media (max-width: 768px) {
    .card {
      width: 100%;
      margin: 0 auto;
    }

    .table-responsive {
      overflow-x: auto;
    }
  }

  .modal-header {
  background: linear-gradient(to right, #02c6f3, #2152ff);
  color: #fff;
  border-bottom: none;
}

.modal-content {
  border-radius: 10px;
  border: none;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
}

.modal-footer .btn-primary {
  background-color: #2152ff;
  border-color: #2152ff;
  transition: all 0.3s ease;
}

.modal-footer .btn-primary:hover {
  background-color: #45a049;
  border-color: #45a049;
}

.modal-footer .btn-secondary {
  background-color: #02c6f3;
  border-color: #02c6f3;
  transition: all 0.3s ease;
}

.modal-footer .btn-secondary:hover {
  background-color: #02c6f3;
  border-color: #02c6f3;
}

#imagePreview {
  max-height: 100%;
  width: auto;
  border: 2px solid #ddd;
  padding: 5px;
  border-radius: 5px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

</style>
@endsection

@section('content')
<div class="container mt-5">
  <div class="card shadow-lg border-light rounded-lg">
    <div class="card-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white">
      <h5 class="mb-0">User Details: {{ $subCategories[0]->user_name }}</h5>
    </div>
    <div class="card-body">
      <!-- User Information Section -->
      <div class="row mb-4">
        <div class="col-md-6">
          <p><strong>Mobile Number:</strong> <span class="text-muted">{{ $subCategories[0]->user_mobile }}</span></p>
          <p><strong>Referral Code:</strong> <span class="text-muted">{{ $subCategories[0]->referal_coupon }}</span></p>
        </div>
        <div class="col-md-6">
          <p><strong>Total Amount Earned:</strong> <span class="text-success">₹{{ number_format($totalEarnedAmount, 2) }}</span></p>
          <p><strong>Coupon Used Count:</strong> <span>{{ $couponUsedCount }}</span></p>
        </div>
      </div>

      <!-- Tip Section -->
      <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
        <strong>Tip:</strong> You can view the coupon used members in the list below.
      </div>

      <!-- Transaction History Section -->
      <h6 class="mt-4 mb-3 text-primary">Transaction History</h6>
      <div class="table-responsive">
	  <input type="hidden" id="paymentType" name="paymentType">
      <input type="hidden" id="refId" name="refId">
      <input type="hidden" id="referalUserCode" name="referalUserCode" value="{{$subCategories[0]->referal_user_code}}">
        <table class="table table-hover table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Plan Name</th>
              <th>Coupon Used User</th>
              <th>Mobile Number</th>
              <th>Coupon Code</th>
              <th>Coupon Created At</th>
              <th>Amount</th>
              <th>Amount Status</th>
              <th>Date</th>
              <th>Image Preview</th>
              <th>Image Upload</th>
            </tr>
          </thead>
          <tbody>
            @foreach($subCategories as $index => $detail)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $detail->planName }}</td>
              <td>{{ $detail->couponUsedUser }}</td>
              <td>{{ $detail->couponUsedUserNumber }}</td>
              <td>{{ $detail->userCouponCode }}</td>
              <td>{{ \Carbon\Carbon::parse($detail->userCouponCreatedAt)->setTimezone('Asia/Kolkata')->format('d M, Y H:i:s') }}</td>
              <td class="text-success">₹{{ number_format($detail->amount_earned, 2) }}</td>
              <td>
                @if($detail->amount_status == 0)
                <span class="badge badge-warning">Not Sent</span>
                @else
                <span class="badge badge-success">Amount Sent</span>
                @endif
              </td>
              <td>{{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Kolkata')->format('d M, Y H:i:s') }}</td>
              <td>
                <img src="{{ $detail->image_url }}" alt="Payment Image" class="img-fluid" style="max-width: 50px; height: auto;" data-bs-toggle="modal" data-bs-target="#imagePreviewModal" id="preview-img" data-image="{{ $detail->image_url }}">
              </td>
              <td>
                <button type="button" class="btn btn-action btn-sm" data-bs-toggle="modal" data-bs-target="#sendAmountModal" data-user-id="{{ $detail->id }}" data-image-url="{{ $detail->image_url }}" data-description="{{ $detail->description }}">
                  <i class="fa fa-cloud-upload" aria-hidden="true"></i>
                  @if($detail->amount_status == 0)
                  Send Amount
                  @else
                  Revert Amount
                  @endif
                </button>
              </td>
            </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="2" class="text-left">Total Amount Earned:</td>
              <td colspan="9" class="text-success">₹{{ number_format($totalEarnedAmount, 2) }}</td>
            </tr>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="2" class="text-left">Total Sent Amount:</td>
              <td colspan="9" class="text-success">₹{{ number_format($totalSentAmount, 2) }}</td>
            </tr>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="2" class="text-left">Total Pending Amount:</td>
              <td colspan="9" class="text-success">₹{{ number_format($totalPendingAmount, 2) }}</td>
            </tr>
          </tfoot>
        </table>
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
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-light rounded-lg">
      <!-- Modal Header -->
      <div class="modal-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white">
        <h5 class="modal-title" id="sendAmountModalLabel">Send Amount</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- Modal Body -->
      <div class="modal-body">
        <form id="sendAmountForm">
          <!-- Upload Image -->
          <div class="mb-3">
            <label for="paymentImage" class="form-label fw-bold">Upload Image</label>
            <input type="file" class="form-control" id="paymentImage" name="paymentImage" accept="image/*" onchange="previewImage(event)">
          </div>

          <!-- Image Preview -->
          <div class="mb-3 text-center" id="imagePreviewContainer" style="display: none;">
            <p class="text-muted small mb-2">Image Preview:</p>
            <img id="imagePreview" src="#" alt="Image Preview" class="img-fluid rounded border" style="max-width: 100%; max-height: 300px;">
          </div>

          <!-- Description -->
          <div class="mb-3">
            <label for="description" class="form-label fw-bold">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter a brief description..."></textarea>
          </div>
        </form>
      </div>

      <!-- Modal Footer -->
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="sendAmountBtn">
          <i class="fa fa-paper-plane me-2"></i> Send Amount
        </button>
      </div>
    </div>
  </div>
</div>
</div>
@endsection


<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- Include Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Include Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@section('scripts')
<script>
$(document).ready(function() {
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
      `<img src="${imageUrl}" alt="Payment Image" class="img-fluid">`
    );
  });

  let selectedId;

  // Open the modal and set user ID
  $('#sendAmountModal').on('show.bs.modal', function(event) {
    $('#description').val('');
    $('#paymentImage').val('');
    $('#imagePreview').html(''); // Clear previous image preview

    const button = $(event.relatedTarget);
    const selectedId = button.data('userId');
    const userImage = button.data('image-url');
    const userDescription = button.data('description');
    $('#paymentType').val(button.data('id'));
    $('#refId').val(selectedId);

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
  const refId = $('#refId').val();
  const referalUserCode = $('#referalUserCode').val();
  const id = $('#id').val();
  formData.append('refid', refId);
  formData.append('paymentType', paymentType);
  formData.append('referalUserCode', referalUserCode);
  formData.append('_token', "{{ csrf_token() }}");

  $.ajax({
    url: "{{ url('/aspirant/change/amount/status') }}",
    method: "POST",
    data: formData,
    contentType: false,
    processData: false,
    success: function(response) {
      if (response && response.Message) {
        toastr.success(response.Message, 'Success');
      } else {
        toastr.warning('Amount updated successfully, but no message returned.', 'Success');
      }
      location.reload(); // Reload the page to update the user list
    },
    error: function(err) {
      const errorMessage = err.responseJSON?.Message || 'Error sending the amount. Please try again.';
      toastr.error(errorMessage, 'Error');
      console.error('Error Details:', err); // Log full error details for debugging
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

  // Image Preview Functionality
function previewImage(event) {
  const imagePreviewContainer = document.getElementById("imagePreviewContainer");
  const imagePreview = document.getElementById("imagePreview");

  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function (e) {
      imagePreview.src = e.target.result;
      imagePreviewContainer.style.display = "block";
    };
    reader.readAsDataURL(file);
  } else {
    imagePreview.src = "#";
    imagePreviewContainer.style.display = "none";
  }
}


});
</script>
@stop
