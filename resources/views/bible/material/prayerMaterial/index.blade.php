@extends('layouts.bible')

@section('styles')
<style>
    .breadcrumb {
        background-color: transparent !important;
        padding: 0;
    }

    .breadcrumb-item a {
        font-size: 14px;
    }

    .breadcrumb-item.active {
        font-weight: bold;
    }

    .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e3e3e3;
    }

    .table th, .table td {
        text-align: center;
        vertical-align: middle;
    }

    .table-responsive {
        margin-top: 1rem;
    }
</style>
@stop

@section('content')

{{-- Toast Messages --}}
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;">
@if(session('success'))
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;">
    <div class="toast align-items-center text-bg-success border-0 show" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                {{ session('success') }}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>
@endif

    @if(session('error'))
        <div class="toast align-items-center text-bg-danger border-0 show mb-2" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    {{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    @endif
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <!-- Header with title and "Add New" button -->
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0">{{ $pageName }}</h6>
                <a href="{{ url('/bible/prayer/material/entry') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus me-1"></i> Add New
                </a>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Title</th>
                                <th>PDF</th>
                                <th>Background Color</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($prayerMaterial as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->title }}</td>
                                    <td>
                                        @if($item->pdf_url)
                                            <a href="{{ $item->pdf_url }}" target="_blank">View</a>
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ $item->bg_color ?? 'N/A' }}</td>
                                    <td>{{ $item->status == 1 ? 'Active' : 'Inactive' }}</td>
                                    <td>
                                        <a href="{{ url('/bible/prayer/material/edit/' . $item->id) }}" class="text-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6">No prayer materials found.</td>
                                </tr>
                            @endforelse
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
    document.addEventListener('DOMContentLoaded', function () {
        const toastEl = document.querySelector('.toast');
        if (toastEl) {
            const toast = new bootstrap.Toast(toastEl);
            toast.show();
        }
    });
</script>
@stop
