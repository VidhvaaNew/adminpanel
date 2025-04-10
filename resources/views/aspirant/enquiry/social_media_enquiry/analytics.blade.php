@extends('layouts.aspirant')

@section('styles')
<style>
  .card-header h6 {
    font-size: 16px;
  }
  .chart-container {
    height: 400px;
  }
</style>
@stop

@section('content-nav')
<nav aria-label="breadcrumb">
  <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
    <li class="breadcrumb-item text-sm">
      <a class="opacity-5 text-dark" href="javascript:;">Vidhvaa</a>
    </li>
    <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Analytics</li>
  </ol>
  <h6 class="font-weight-bolder mb-0">Analytics</h6>
</nav>
@stop

@section('content')
<div class="card mb-4">
  <div class="card-header">
    <h6 class="mb-0">Enquiry Analytics</h6>
  </div>
  
  <div class="card-body">
    <div class="chart-container">
      <canvas id="analyticsChart"></canvas>
    </div>
  </div>
</div>

@stop

@section('scripts')
<script>
  var ctx = document.getElementById('analyticsChart').getContext('2d');
  var analyticsChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ['January', 'February', 'March', 'April', 'May', 'June'],
      datasets: [{
        label: 'Enquiry Trends',
        data: [12, 19, 3, 5, 2, 3],
        borderColor: 'rgba(75, 192, 192, 1)',
        backgroundColor: 'rgba(75, 192, 192, 0.2)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>
@stop
