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

    .nav-pills .nav-link {
        font-size: 14px;
    }

    .table th, .table td {
        text-align: center;
        vertical-align: middle;
    }

    .table-responsive {
        margin-top: 1rem;
    }

    .tab-content .tab-pane {
        padding: 1rem 0;
    }
</style>
@stop

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0">Dashboard</h6> <!-- Shortened Title -->
            </div>
            <div class="card-body">
                <!-- Main Tabs -->
                <ul class="nav nav-tabs" id="mainTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="buttons-tab" data-bs-toggle="tab" href="#buttons" role="tab">Buttons</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="headerImages-tab" data-bs-toggle="tab" href="#headerImages" role="tab">Headers</a> <!-- Shortened Tab -->
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <!-- Buttons Tab -->
                    <div class="tab-pane fade show active" id="buttons" role="tabpanel">
                        <ul class="nav nav-pills mb-3" id="buttonsSubTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="rc-tab" data-bs-toggle="pill" href="#rcButtons" role="tab">RC</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="csi-tab" data-bs-toggle="pill" href="#csiButtons" role="tab">CSI</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="rcButtons" role="tabpanel">
                                <div id="rcButtonsContent">Loading...</div>
                            </div>
                            <div class="tab-pane fade" id="csiButtons" role="tabpanel">
                                <div id="csiButtonsContent">Loading...</div>
                            </div>
                        </div>
                    </div>

                    <!-- Header Images Tab -->
                    <div class="tab-pane fade" id="headerImages" role="tabpanel">
                        <ul class="nav nav-pills mb-3" id="headerImagesSubTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="rc-hi-tab" data-bs-toggle="pill" href="#rcHeaderImages" role="tab">RC</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="csi-hi-tab" data-bs-toggle="pill" href="#csiHeaderImages" role="tab">CSI</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="rcHeaderImages" role="tabpanel">
                                <div id="rcHeaderImagesContent">Loading...</div>
                            </div>
                            <div class="tab-pane fade" id="csiHeaderImages" role="tabpanel">
                                <div id="csiHeaderImagesContent">Loading...</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('scripts')
<script>
    $(document).ready(function () {
        const fetchContent = (type, target) => {
            $.ajax({
                url: `/bible/dashboard/materials/${type}`,
                method: 'GET',
                beforeSend: () => {
                    $(target).html('Loading...');
                },
                success: (data) => {
                    let html = `
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Title</th>
                                        <th>Category</th>
                                        <th>Status</th>
                                        <th>Language</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>`;
                    data.forEach((item, index) => {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${item.title}</td>
                                <td>${item.ct_name}</td>
                                <td>${item.show_status === 1 ? 'Active' : 'Inactive'}</td>
                                <td>${item.language}</td>
                                <td>
                                    <a href="/bible/dashboard/material/edit/${item.id}" class="text-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>`;
                    });
                    html += `</tbody></table></div>`;
                    $(target).html(html);
                },
                error: () => {
                    $(target).html('<p>Error loading data.</p>');
                }
            });
        };

        const tabMappings = {
            '#rcButtons': 'rc',
            '#csiButtons': 'csi',
            '#rcHeaderImages': 'rc-hi',
            '#csiHeaderImages': 'csi-hi'
        };

        // Load content dynamically when tab is shown
        Object.keys(tabMappings).forEach(tabId => {
            $(`[href="${tabId}"]`).on('shown.bs.tab', function () {
                fetchContent(tabMappings[tabId], `${tabId}Content`);
            });
        });

        // Trigger initial load for the first active tab
        $('[href="#rcButtons"]').trigger('shown.bs.tab');
    });
</script>
@stop
