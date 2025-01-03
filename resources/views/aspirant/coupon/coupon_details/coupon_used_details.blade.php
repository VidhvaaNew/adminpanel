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
    background: linear-gradient(to right, #6a1b9a, #283593);
    color: #ffffff;
  }

  .card {
    padding: 20px;
    margin: 10px;
    width: calc(113% + 40px); /* Increase card size */
  }

  .card-body {
    padding: 30px;
  }

  .list-group {
    margin-top: 20px;
  }
</style>
@endsection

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
        <div class="col-md-6">
          <p><strong>Mobile Number:</strong> <span class="text-muted">{{ $subCategories[0]->user_mobile }}</span></p>
          <p><strong>Referral Code:</strong> <span class="text-muted">{{ $subCategories[0]->referal_coupon }}</span></p>
        </div>
        <div class="col-md-6">
          <p><strong>Total Amount Earned:</strong> <span class="text-success">₹{{ number_format($totalEarnedAmount, 2) }}</span></p>
          <p><strong>Coupon Used Count:</strong> <span>{{ $couponUsedCount }}</span></p>
        </div>
      </div>

      <!-- Interactive Tip Section -->
      <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
        <strong>Tip:</strong> You can view the coupon used members in the list below.
      </div>

      <!-- Transaction History Section -->
      <h6 class="mt-4 mb-3 text-primary">Transaction History</h6>
      <div class="list-group">
        <table class="table table-hover table-bordered table-striped">
          <thead class="thead-dark">
            <tr>
              <th class="text-center">#</th>
              <th class="text-center">Plan Name</th>
              <th class="text-center">Coupon Used User</th>
              <th class="text-center">Mobile Number</th>
              <th class="text-center">Coupon Code</th>
              <th class="text-center">Coupon Created At</th>
              <th class="text-center">Amount</th>
              <th class="text-center">Amount Status</th>
              <th class="text-center">Date</th>
            </tr>
          </thead>
          <tbody>
            @foreach($subCategories as $index => $detail)
            <tr>
              <td class="text-center">{{ $index + 1 }}</td>
              <td class="text-center">{{ $detail->planName }}</td>
              <td class="text-center">{{ $detail->couponUsedUser }}</td>
              <td class="text-center">{{ $detail->couponUsedUserNumber }}</td>
              <td class="text-center">{{ $detail->userCouponCode }}</td>
              <td class="text-center">{{ \Carbon\Carbon::parse($detail->userCouponCreatedAt)->setTimezone('Asia/Kolkata')->format('d M, Y H:i:s') }}</td>
              <td class="text-center text-success">₹{{ number_format($detail->amount_earned, 2) }}</td>
              <td class="text-center">
                @if($detail->amount_status == 0)
                <span class="badge badge-warning">Not Sent</span>
                @else
                <span class="badge badge-success">Amount Sent</span>
                @endif
              </td>
              <td class="text-center">
                {{ \Carbon\Carbon::parse($detail->created_at)->setTimezone('Asia/Kolkata')->format('d M, Y H:i:s') }}
              </td>
            </tr>
            @endforeach
          </tbody>

          <!-- Summary Rows -->
          <tfoot>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="6" class="text-right">Total Amount Earned:</td>
              <td colspan="3" class="text-success">₹{{ number_format($totalEarnedAmount, 2) }}</td>
            </tr>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="6" class="text-right">Total Sent Amount:</td>
              <td colspan="3" class="text-success">₹{{ number_format($totalSentAmount, 2) }}</td>
            </tr>
            <tr class="font-weight-bold text-uppercase bg-light">
              <td colspan="6" class="text-right">Total Pending Amount:</td>
              <td colspan="3" class="text-success">₹{{ number_format($totalPendingAmount, 2) }}</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Tooltip Initialization -->
<script>
  $(function () {
    $('[data-toggle="tooltip"]').tooltip();
  });
</script>
@endsection
