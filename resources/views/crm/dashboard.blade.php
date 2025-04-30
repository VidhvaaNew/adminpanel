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
        overflow-x: auto;
        gap: 0.5rem;
        max-width: 240px;
        padding: 0.25rem;
        scroll-behavior: smooth;
    }
    .carousel-indicators-top::-webkit-scrollbar {
        display: none;
    }
    .carousel-indicators-top button {
        flex: 0 0 auto;
        background-color: #0d6efd;
        width: 12px;
        height: 12px;
        border-radius: 50%;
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
    <div class="top-carousel-controls">
        <button class="btn btn-outline-primary" data-bs-target="#dashboardCarousel" data-bs-slide="prev">
            <i class="bi bi-arrow-left-circle me-2"></i>Previous
        </button>

        <div class="carousel-indicators-top" id="carouselDots">
            @for ($i = 0; $i < count($planDetails); $i++)
            <button type="button" data-bs-target="#dashboardCarousel" data-bs-slide-to="{{ $i }}"
                class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}"
                aria-label="Slide {{ $i+1 }}"></button>
            @endfor
        </div>

        <button class="btn btn-outline-primary" data-bs-target="#dashboardCarousel" data-bs-slide="next">
            Next <i class="bi bi-arrow-right-circle ms-2"></i>
        </button>
    </div>

    <div id="dashboardCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="300000">
        <div class="carousel-inner">
            @foreach($planDetails as $index => $plan)
            <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                <div class="container-fluid py-4">
                    <div class="mb-4 text-center">
                    <h2 class="fw-bold text-primary">
                    <a href="{{ route('contacts.store', ['id' => $plan->plan_code]) }}" class="text-primary text-decoration-none">
                            {{ $plan->plan_name }} - {{ $plan->plan_code }}
                        </a>
                    </h2>
                        <p class="text-muted">Overview of Vidhvaa's performance metrics</p>
                    </div>

                    <div class="row g-4 mb-5">
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0 rounded-4 p-4 text-white bg-primary">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase small mb-1">Enquires</h6>
                                        <h3 class="fw-bold mb-0">3253</h3>
                                    </div>
                                    <i class="bi bi-person-check-fill fs-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0 rounded-4 p-4 text-white bg-info">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase small mb-1">Subscribers</h6>
                                        <h3 class="fw-bold mb-0">{{ @$plan->user_count }}</h3>
                                    </div>
                                    <i class="bi bi-briefcase-fill fs-1"></i>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0 rounded-4 p-4 text-white bg-success">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase small mb-1">Enquiry Converted</h6>
                                        <h3 class="fw-bold mb-0">312</h3>
                                    </div>
                                    <i class="bi bi-check-circle-fill fs-1"></i>
                                </div>
                            </div>
                        </div> 
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0 rounded-4 p-4 text-white bg-warning">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="text-uppercase small mb-1">Revenue</h6>
                                        <h3 class="fw-bold mb-0">₹{{ @$plan->planRevenueAmount }}</h3>
                                    </div>
                                    <i class="bi bi-currency-rupee fs-1"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4">
                        <div class="col-lg-8">
                            <div class="card shadow-lg rounded-4 p-4 chart-container">
                                <h5 class="mb-4">Sales Performance (Last 6 Months)</h5>
                                <canvas id="salesChart{{ $index + 1 }}"></canvas>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card shadow-lg rounded-4 p-4 chart-container">
                                <h5 class="mb-4">Leads Conversion Rate</h5>
                                <canvas id="leadsChart{{ $index + 1 }}"></canvas>
                            </div>
                        </div>
                    </div>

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
            @endforeach
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const planChartData = @json($planDetails);

    planChartData.forEach((plan, index) => {
        const planIndex = index + 1;
        const labels = plan.payment_date.split(',').map(date => date.trim());
        const dataValues = plan.user_payment_count.split(',').map(value => parseInt(value.trim()));

        const salesCtx = document.getElementById('salesChart' + planIndex)?.getContext('2d');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: `${plan.plan_name} Revenue`,
                        data: dataValues,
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
                    maintainAspectRatio: false,
                    scales: {
                        x: { title: { display: true, text: 'Date' }},
                        y: { title: { display: true, text: 'Total Payments' }, beginAtZero: true }
                    }
                }
            });
        }

        const leadsCtx = document.getElementById('leadsChart' + planIndex)?.getContext('2d');
        if (leadsCtx) {
            const total = plan.user_count || 0;
            const converted = Math.floor(total * 0.6);
            const inProgress = Math.floor(total * 0.25);
            const lost = total - converted - inProgress;

            new Chart(leadsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Converted', 'In Progress', 'Lost'],
                    datasets: [{
                        label: 'Leads Status',
                        data: [converted, inProgress, lost],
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
    });

    const carousel = document.getElementById('dashboardCarousel');
    const indicatorButtons = document.querySelectorAll('.carousel-indicators-top button');
    const dotsContainer = document.getElementById('carouselDots');

    carousel.addEventListener('slid.bs.carousel', function (event) {
        const newIndex = event.to;
        indicatorButtons.forEach(btn => btn.classList.remove('active'));
        const activeDot = indicatorButtons[newIndex];
        if (activeDot) {
            activeDot.classList.add('active');
            activeDot.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
        }
    });
</script>
@endsection
