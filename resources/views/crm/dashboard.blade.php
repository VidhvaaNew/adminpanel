@extends('layouts.crm')

@section('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    body {
        margin: 0;
        padding: 0;
        overflow-x: hidden;
        background-color: #f4f7fa;
    }

    .carousel-item {
        min-height: 100vh;
        padding: 2rem;
        overflow-y: auto;
    }

    .chart-container {
        position: relative;
        height: 350px;
    }

    /* Top navigation style */
    .top-carousel-controls {
        background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        position: sticky;
        top: 0;
        z-index: 1050;
        padding: 0.75rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .carousel-indicators-top {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0;
    }

    .carousel-indicators-top button {
        background-color: #0d6efd;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        margin: 0 5px;
        opacity: 0.5;
        transition: all 0.3s ease;
        border: none;
    }

    .carousel-indicators-top .active {
        opacity: 1;
        transform: scale(1.3);
    }
</style>
@stop

@section('content-nav')
<!-- Navigation removed for full page view -->
@stop

@section('content')
<div class="container-fluid p-0">

    <!-- Top Navigation Bar -->
    <div class="top-carousel-controls">
        <button class="btn btn-outline-primary" data-bs-target="#dashboardCarousel" data-bs-slide="prev">
            <i class="bi bi-arrow-left-circle me-2"></i>Previous
        </button>

        <div class="carousel-indicators-top">
            @for ($i = 0; $i < 3; $i++)
            <button type="button" data-bs-target="#dashboardCarousel{{$i}}" data-bs-slide-to="{{ $i }}"
                class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $i+1 }}"></button>
            @endfor
        </div>

        <button class="btn btn-outline-primary" data-bs-target="#dashboardCarousel" data-bs-slide="next">
            Next <i class="bi bi-arrow-right-circle ms-2"></i>
        </button>
    </div>

    <!-- Carousel -->
   
    <div id="dashboardCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="300000">
        <div class="carousel-inner">
        @for ($i = 1; $i <= 3; $i++)
            <div class="carousel-item {{ $i === 1 ? 'active' : '' }}">
                <div class="container-fluid py-4">
                    <!-- Header -->
                    <div class="mb-4">
                        <h2 class="fw-bold text-center text-primary">CRM Dashboard - Slide {{ $i }}</h2>
                        <p class="text-center text-muted">Overview of your sales, leads, and performance metrics</p>
                    </div>

                    <!-- KPI Cards -->
                    <div class="row g-4 mb-5">
                        @foreach ([
                            ['title' => 'New Leads', 'value' => '1,245', 'icon' => 'person-plus-fill', 'color' => 'primary'],
                            ['title' => 'Opportunities', 'value' => '567', 'icon' => 'briefcase-fill', 'color' => 'info'],
                            ['title' => 'Deals Closed', 'value' => '312', 'icon' => 'check-circle-fill', 'color' => 'success'],
                            ['title' => 'Revenue', 'value' => '$89,000', 'icon' => 'currency-dollar', 'color' => 'warning']
                        ] as $card)
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0 rounded-4 p-4 text-white bg-{{ $card['color'] }}">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase small mb-1">{{ $card['title'] }}</h6>
                                        <h3 class="fw-bold mb-0">{{ $card['value'] }}</h3>
                                    </div>
                                    <i class="bi bi-{{ $card['icon'] }} fs-1"></i>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <!-- Charts -->
                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card shadow-lg rounded-4 p-4 chart-container">
                                <h5 class="mb-4">Sales Performance (Last 6 Months)</h5>
                                <canvas id="salesChart{{ $i }}"></canvas>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow-lg rounded-4 p-4 chart-container">
                                <h5 class="mb-4">Leads Conversion Rate</h5>
                                <canvas id="leadsChart{{ $i }}"></canvas>
                            </div>
                        </div>
                    </div>

                    <!-- Activities -->
                    <div class="card shadow-lg rounded-4 p-4 mt-5">
                        <h5 class="mb-4">Recent Activities</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">📧 Email campaign sent to 1,200 recipients</li>
                            <li class="list-group-item">📞 Call scheduled with John Doe</li>
                            <li class="list-group-item">🔁 Opportunity stage moved for GlobalCorp</li>
                            <li class="list-group-item">✅ Deal closed with FutureTech</li>
                        </ul>
                    </div>
                </div>
            </div>
            @endfor
        </div>
    </div>
   

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    for (let i = 1; i <= 3; i++) {
        const salesCtx = document.getElementById('salesChart' + i).getContext('2d');
        new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                datasets: [{
                    label: 'Sales Revenue',
                    data: [12000, 18000, 14000, 20000, 17000, 22000],
                    borderColor: '#0d6efd',
                    backgroundColor: 'rgba(13, 110, 253, 0.2)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 5
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { mode: 'index', intersect: false }
                },
                interaction: { mode: 'nearest', axis: 'x', intersect: false },
                responsive: true,
                maintainAspectRatio: false
            }
        });

        const leadsCtx = document.getElementById('leadsChart' + i).getContext('2d');
        new Chart(leadsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Converted', 'In Progress', 'Lost'],
                datasets: [{
                    label: 'Leads Status',
                    data: [60, 25, 15],
                    backgroundColor: ['#198754', '#0dcaf0', '#dc3545'],
                    borderWidth: 1
                }]
            },
            options: {
                plugins: {
                    legend: { position: 'bottom' }
                },
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
</script>
@endsection
