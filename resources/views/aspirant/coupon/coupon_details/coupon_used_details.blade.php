@extends('layouts.aspirant')

@section('styles')
<style>
  .alert-info {
    color: #ffffff;
    background-color: #d1f3fa;
    border-color: #b9ecf8;
  }

  .badge-success{

    color:rgb(52, 168, 6);
  }

  .badge-warning{

    color:rgb(241, 8, 8);

  }
</style>
@stop

@section('content')
<div class="container mt-5">
  <!-- Main Card -->
  <div class="card shadow-lg border-light rounded-lg">
    <div class="card-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white rounded-top">
      <h5 class="mb-0">User Details: {{ $subCategories[0]->user_name }}</h5>
    </div>
    <div class="card-body">
      <!-- User Information Section -->
      <div class="row mb-4">
        <div class="col-md-6 mb-3">
          <p><strong>Mobile Number:</strong> <span class="text-muted">{{ $subCategories[0]->user_mobile }}</span></p>
          <p><strong>Referral Code:</strong> <span class="text-muted">{{ $subCategories[0]->referal_coupon }}</span></p>
        </div>
        <div class="col-md-6 mb-3">
          <p><strong>Total Amount Earned:</strong> <span class="text-success">₹{{ number_format($totalEarnedAmount, 2) }}</span></p>
          <p><strong>Coupon Used Count:</strong> <span>{{ $couponUsedCount }}</span></p>
        </div>
      </div>

      <!-- Interactive Tip Section -->
      <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
        <strong>Tip:</strong> You can view the coupon used members in this list below.
      </div>

      <!-- Transaction History Section -->
      <h6 class="mt-4 mb-3 text-primary">Transaction History</h6>
      <table class="table table-hover table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th class="text-center">#</th>
            <th class="text-center">Plan Name</th>
            <th class="text-center">Coupon Used User</th>
            <th class="text-center">Amount</th>
            <th class="text-center">Amount Status</th> <!-- New column -->
            <th class="text-center">Date</th>
          </tr>
        </thead>
        <tbody>
         
          @foreach($subCategories as $index => $detail)
          <tr class="transaction-row" data-toggle="tooltip" data-placement="top" title="Click for more details">
            <td class="text-center">{{ $index + 1 }}</td>
            <td class="text-center">{{ $detail->planName }}</td>
            <td class="text-center">{{ $detail->couponUsedUser }}</td>
            <td class="text-center text-success">₹{{ number_format($detail->amount_earned, 2) }}</td>
            <td class="text-center">
              <!-- Displaying Amount Status -->
              @if($detail->amount_status == 0)
              <span class="badge badge-warning">Not Sent</span>
              @else
              <span class="badge badge-success">Amount Sent</span>
              @endif
            </td>
            <td class="text-center" data-toggle="modal" data-target="#transactionModal-{{ $index }}">
              {{ \Carbon\Carbon::parse($detail->created_at)->format('d M, Y') }}
            </td>
          </tr>
          <!-- Modal for Transaction Details -->
          <div class="modal fade" id="transactionModal-{{ $index }}" tabindex="-1" role="dialog" aria-labelledby="transactionModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="document">
              <div class="modal-content rounded-lg">
                <div class="modal-header bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-500 text-white">
                  <h5 class="modal-title" id="transactionModalLabel">Transaction Details</h5>
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                  </button>
                </div>
                <div class="modal-body">
                  <p><strong>Plan Name:</strong> {{ $detail->planName }}</p>
                  <p><strong>Coupon Used User:</strong> {{ $detail->couponUsedUser }}</p>
                  <p><strong>Amount Earned:</strong> ₹{{ number_format($detail->amount_earned, 2) }}</p>
                  <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($detail->created_at)->format('d M, Y') }}</p>
                  <p><strong>Amount Status:</strong>
                    @if($detail->amount_status == 0)
                    <span class="badge badge-warning">Not Sent</span>
                      
                    @else
                    <span class="badge badge-success">Amount Sent</span>
                    @endif
                  </p>
                  <p><strong>Additional Info:</strong> Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus luctus urna sed urna ultricies ac tempor dui sagittis.</p>
                </div>
                <div class="modal-footer">
                  <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
              </div>
            </div>
          </div>
      
          @endforeach
        </tbody>
        <!-- Total Row -->
        <tfoot>
          <tr class="font-weight-bold text-uppercase bg-light">
            <td colspan="3" class="text-right">Total Amount Earned:</td>
            <td class="text-center text-success">₹{{ number_format($totalEarnedAmount, 2) }}</td>
            <td></td>
            <td></td>
          </tr>
          <tr class="font-weight-bold text-uppercase bg-light">
            <td colspan="3" class="text-right">Total Sent Amount:</td>
            <td class="text-center text-success">₹{{ number_format($totalSentAmount, 2) }}</td>
            <td></td>
            <td></td>
          </tr>
          <tr class="font-weight-bold text-uppercase bg-light">
            <td colspan="3" class="text-right">Total Pending Amount:</td>
            <td class="text-center text-success">₹{{ number_format($totalPendingAmount, 2) }}</td>
            <td></td>
            <td></td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

<!-- Include Bootstrap 4 JS for Modal & Tooltip Functionality -->
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip();
  });
</script>

@endsection
