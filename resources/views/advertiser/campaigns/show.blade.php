@extends('advertiser.layouts.app')
@section('title', 'Campaign Details')
@section('content')

    @push('styles')
        <link rel="stylesheet" href="{{ asset('advertiser/css/campaignShow.css') }}">
    @endpush

    <?php

    use App\Models\Campaign;

    $pending = Campaign::PENDING;
    $approved = Campaign::APPROVED;
    $running = Campaign::RUNNING;
    $cancelled = Campaign::CANCELLED;
    $completed = Campaign::COMPLETED;
    $rejected = Campaign::REJECTED;

    $regionLabels = $regionData = null;
    ?>

    <div class="card shadow-none mb-3 border-0 bg-primary">
        <div class="card-body py-3 row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="text-white mb-2">
                        <h5 class="text-capitalize fw-bold text-white mb-2">{{ $campaign->name }}</h5>
                    </div>
                    @if ($campaign->status == $pending)
                        <a href="{{ route('advertiser.campaigns.report', $campaign->id) }}" class="btn btn-light btn-sm">
                            <i class="bx bx-show"></i>
                        </a>
                    @elseif ($campaign->status == $completed)
                        <span class="badge bg-light border text-dark">Completed</span>
                    @endif
                </div>

                <div
                    class="d-flex justify-content-start align-items-center {{ $campaign->status == $cancelled ? 'd-none' : '' }}">
                    <div class="d-flex flex-column text-start me-3">
                        <small class="text-white"><b>Start Date</b></small>
                        <span class="text-white">{{ date('d-m-Y', strtotime($campaign->start_date)) }}</span>
                    </div>
                    <span class="mx-3 text-white">|</span>
                    <div class="d-flex flex-column text-start">
                        <small class="text-white"><b>End Date</b></small>
                        <span
                            class="text-white">{{ is_null($campaign->end_date) ? '' : date('d-m-Y', strtotime($campaign->end_date)) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($campaign->status == $pending)
        <div class="mt-3">
            <p class="text-center fw-bold">Campaign is pending, waiting for admin to approve.</p>
        </div>
        <div class="d-flex justify-content-center">
            <button type="button" class="btn btn-danger btn-sm d-flex align-items-center" data-bs-toggle="modal"
                data-bs-target="#cmpDeleteModal">
                <i class="bx bx-trash me-1"></i> Delete Campaign
            </button>
        </div>

        @include('includes.advertiser.campaign.deleteModal')
    @endif

    @if ($campaign->status == $cancelled)
        <div class="mt-3">
            <p class="text-center fw-bold">Campaign is rejected.</p>
        </div>
    @endif

    @if ($campaign->status == $approved || $campaign->status == $running || $campaign->status == $completed)
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="mb-0">Summary</h5>
            <div>
                <a href="{{ route('advertiser.campaigns.report', $campaign->id) }}" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-download me-1"></i>Report
                </a>
            </div>
        </div>
        <div class="row mb-2 g-2">
            @foreach ($widgets as $widget)
                @if ($widget['title'] != 'Campaigns')
                    <div class="col-6 col-xl-3 mb-1">
                        <x-advertiser.widget-card :icon="$widget['icon']">
                            <small class="mb-2">{{ $widget['title'] }}</small>
                            <h5 class="mb-1 fw-bold">
                                {{ $widget['value'] }}
                            </h5>
                            <small class="mb-0 small">{{ $widget['subtitle'] }}</small>
                        </x-advertiser.widget-card>
                    </div>
                @endif
            @endforeach
        </div>
        <?php
        if ((isset($running) && $campaign->status == $running) || $campaign->status == $completed) {
            $ageGroup = [];

            foreach ($campaign->age_groups as $age) {
                $label = "{$age->from}" . ($age->to ? "-{$age->to}" : '+');
                $male = $age->pivot->male;
                $female = $age->pivot->female;

                if (isset($ageGroup[$label])) {
                    $ageGroup[$label]['male'] += $male;
                    $ageGroup[$label]['female'] += $female;
                } else {
                    $ageGroup[$label] = [
                        'male' => $male,
                        'female' => $female,
                    ];
                }
            }

            $ageLabels = json_encode(array_keys($ageGroup));
            $maleAgeData = json_encode(array_column($ageGroup, 'male'));
            $femaleAgeData = json_encode(array_column($ageGroup, 'female'));
        }
        ?>

        <?php
        if ($campaign->status == $running || $campaign->status == $completed) {
            foreach ($campaign->regions as $region) {
                $name = $region->name;
                $value = $region->pivot->value;

                if (isset($aggregated[$name])) {
                    $aggregated[$name] += $value;
                } else {
                    $aggregated[$name] = $value;
                }
            }
            $regionLabels = json_encode(array_keys($aggregated));
            $regionData = json_encode(array_values($aggregated));
        }
        ?>
        <div class="row row-cols-1 row-cols-md-3 g-3 mb-3">
            <div class="col">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="m-0">Audience</h5>
                    </div>
                    <div class="card-body d-flex justify-content-center">
                        <div style="height:260px;width:260px;">
                            <canvas id="genderChart"></canvas>
                            <div class="d-flex justify-content-between pb-3">
                                <span class="small">Male: <b>{{ $campaign->fb_male_audience }}%</b></span>
                                <span class="small">Female: <b>{{ $campaign->fb_female_audience }}%</b></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="m-0">Audience Age Group</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="ageGroupChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card h-100">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="m-0">Region</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="regionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <h5 class="mb-2">Analytics</h5>

        <div class="card shadow-sm mb-0">
            <div class="card-header bg-light py-2 px-2 rounded-1">
                <ul class="nav nav-pills mb-0" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-fb-insights" aria-controls="tab-fb-insights" aria-selected="true">
                            Facebook
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                            data-bs-target="#tab-yt-insights" aria-controls="tab-yt-insights" aria-selected="false">
                            YouTube
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content px-0">
            <!-- Facebook Insights Tab -->
            <div class="tab-pane fade show active" id="tab-fb-insights" role="tabpanel" aria-labelledby="tab-fb-insights">
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card cursor-pointer" data-bs-toggle="modal"
                            data-bs-target="#insightModalFb">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->fb_impressions) }}</h4>
                                    <small class="mb-0 custom-p">Impression</small>
                                </div>
                                <i class="bx bx-line-chart fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->fb_views) }}</h4>
                                    <small class="mb-0 custom-p">Views</small>
                                </div>
                                <i class="bx bx-show-alt fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->fb_fifteen_seconds_views) }}
                                    </h4>
                                    <small class="mb-0 custom-p small">15s Views</small>
                                </div>
                                <i class="bx bx-show-alt fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ count($campaign_publishers) }}</h4>
                                    <small class="mb-0 custom-p">
                                        <a href="javascript:void(0)" data-bs-toggle="modal"
                                            data-bs-target="#publishersModal">Publishers</a>
                                    </small>
                                </div>
                                <i class="bx bx-user-plus fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($video_content_facebook) }}</h4>
                                    <small class="mb-0 custom-p"><a
                                            href="{{ route('advertiser.campaigns.contents', ['campaign' => $campaign->id]) }}?platform=facebook"
                                            class="link-primary">Contents</a>
                                    </small>
                                </div>
                                <i class="bx bx-video fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->fb_likes) }}</h4>
                                    <small class="mb-0 custom-p">Likes</small>
                                </div>
                                <i class="bx bx-like fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->fb_comments) }}</h4>
                                    <small class="mb-0 custom-p">Comments</small>
                                </div>
                                <i class="bx bx-message-dots fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ money($campaign->cpm) }}</h4>
                                    <small class="mb-0 custom-p">CPM</small>
                                </div>
                                <i class="bx bx-credit-card fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ money($campaign->cpv) }}</h4>
                                    <small class="mb-0 custom-p">CPV</small>
                                </div>
                                <i class="bx bx-credit-card fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12  mb-3">
                        <div class="card h-100">
                            <div class="card-header d-flex align-items-center justify-content-between">
                                <h5 class="m-0">Hook Rate, Hold Rate, VCR</h5>
                            </div>
                            <div class="card-body">
                                <div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="fw-medium mb-0 text-heading">Hook Rate</p>
                                        <small>{{ $campaign->hook_rate }}%</small>
                                    </div>
                                    <div class="progress w-100" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ $campaign->hook_rate }}%"
                                            aria-valuenow="{{ $campaign->hook_rate }}%" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="fw-medium mb-0 text-heading">Hold Rate</p>
                                        <small>{{ $campaign->hold_rate }}%</small>
                                    </div>
                                    <div class="progress w-100" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ $campaign->hold_rate }}%"
                                            aria-valuenow="{{ $campaign->hold_rate }}%" aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <p class="fw-medium mb-0 text-heading">Video Completion Rate (VCR)</p>
                                        <small>{{ $campaign->vcr }}%</small>
                                    </div>
                                    <div class="progress w-100" style="height: 8px;">
                                        <div class="progress-bar" style="width: {{ $campaign->vcr }}%"
                                            aria-valuenow="{{ $campaign->vcr }}%" aria-valuemin="0" aria-valuemax="100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- YouTube Insights Tab -->
            <div class="tab-pane fade" id="tab-yt-insights" role="tabpanel" aria-labelledby="tab-yt-insights">
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card cursor-pointer" data-bs-toggle="modal"
                            data-bs-target="#insightModalYt">
                            <div class="card-body d-flex justify-content-between p-2 ">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->yt_impressions) }}</h4>
                                    <small class="mb-0 custom-p">Impression</small>

                                </div>
                                <i class="bx bx-line-chart fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>


                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="card shadow-sm h-100 hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->yt_views) }}</h4>
                                    <small class="mb-0 custom-p">Views</small>
                                </div>
                                <i class="bx bx-show-alt fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm h-100 hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ count($campaign_publishers) }}</h4>
                                    <small class="mb-0 custom-p"><a href="javascript:void(0)" data-bs-toggle="modal"
                                            data-bs-target="#publishersModal">Publishers</a></small>
                                </div>
                                <i class="bx bx-user-plus fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($video_content_youtube) }}</h4>
                                    <small class="mb-0 custom-p"><a
                                            href="{{ route('advertiser.campaigns.contents', ['campaign' => $campaign->id]) }}?platform=youtube"
                                            class="link-primary">Contents</a>
                                    </small>
                                </div>
                                <i class="bx bx-video fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->yt_likes) }}</h4>
                                    <small class="mb-0 custom-p">Likes</small>
                                </div>
                                <i class="bx bx-like fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ format_number($campaign->yt_comments) }}</h4>
                                    <small class="mb-0 custom-p">Comments</small>
                                </div>
                                <i class="bx bx-message-dots fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ money($campaign->cpm) }}</h4>
                                    <small class="mb-0 custom-p">CPM</small>
                                </div>
                                <i class="bx bx-credit-card fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-4 col-lg-3">
                        <div class="card shadow-sm hover-scale insight-card">
                            <div class="card-body d-flex justify-content-between p-2">
                                <div class="d-flex flex-column align-items-start justify-content-between">
                                    <h4 class="mb-1 custom-h4">{{ money($campaign->cpv) }}</h4>
                                    <small class="mb-0 custom-p">CPV</small>
                                </div>
                                <i class="bx bx-credit-card fs-2 text-primary custom-icon"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    @include('advertiser.includes.selected-publishers')
    <?php
    $aggregatedViews = [];

    if ($campaign->status == Campaign::RUNNING) {
        $dailyViews = $campaign->dailyViews();

        foreach ($dailyViews as $view) {
            $dateObj = DateTime::createFromFormat('Y-m-d', $view['date']);
            $formattedDate = $dateObj->format('F j');

            if (isset($aggregatedViews[$formattedDate])) {
                $aggregatedViews[$formattedDate] += $view['views'];
            } else {
                $aggregatedViews[$formattedDate] = $view['views'];
            }
        }

        $months = array_keys($aggregatedViews);
        $monthNumbers = array_map(function ($month) {
            return date_parse($month)['month'];
        }, $months);
        array_multisort($monthNumbers, SORT_ASC, $aggregatedViews);

        $viewDates = json_encode(array_keys($aggregatedViews));
        $viewCounts = json_encode(array_values($aggregatedViews));
    }
    ?>
    @include('includes.advertiser.campaign.impressionModal', [
        'id' => 'insightModalYt',
        'title' => 'Youtube Impressions',
        'canvasId' => 'ytImpressionChart',
    ])
    @include('includes.advertiser.campaign.impressionModal', [
        'id' => 'insightModalFb',
        'title' => 'Facebook Impressions',
        'canvasId' => 'fbImpressionChart',
    ])

    @push('scripts')
        @if ($campaign->status == $running || $campaign->status == $completed)
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                $(document).ready(function() {
                    let dates = <?php echo $viewDates ?? '[]'; ?>;
                    let views = <?php echo $viewCounts ?? '[]'; ?>;

                    function renderChart() {
                        let ctx = document.getElementById('fbImpressionChart');
                        if (!ctx) return;

                        new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: dates,
                                datasets: [{
                                    label: 'Daily Views',
                                    data: views,
                                    backgroundColor: 'rgba(0, 123, 255, 1)',
                                    borderWidth: 2,
                                    fill: true,
                                    tension: 0.4
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    x: {
                                        title: {
                                            display: true,
                                            text: ''
                                        }
                                    },
                                    y: {
                                        title: {
                                            display: true,
                                            text: ''
                                        },
                                        beginAtZero: true
                                    }
                                }
                            }
                        });
                    }

                    $('#insightModalFb').on('shown.bs.modal', function() {
                        setTimeout(renderChart, 100);
                    });
                });
            </script>
            <script>
                $(document).ready(function() {
                    let dates = <?php echo $viewDates ?? '[]'; ?>;
                    let views = <?php echo $viewCounts ?? '[]'; ?>;

                    $('#insightModalYt').on('shown.bs.modal',
                        function() {

                            let ctx = document.getElementById('ytImpressionChart');
                            if (!ctx) return;

                            new Chart(ctx, {
                                type: 'bar',
                                data: {
                                    labels: dates,
                                    datasets: [{
                                        label: 'Daily Views',
                                        data: views,
                                        backgroundColor: 'rgba(0, 123, 255, 1)',
                                        borderWidth: 2,
                                        fill: true,
                                        tension: 0.4
                                    }]
                                },
                                options: {
                                    responsive: true,
                                    maintainAspectRatio: false,
                                    scales: {
                                        x: {
                                            title: {
                                                display: true,
                                                text: ''
                                            }
                                        },
                                        y: {
                                            title: {
                                                display: true,
                                                text: ''
                                            },
                                            beginAtZero: true
                                        }
                                    }
                                }
                            });
                        }
                    );
                });
            </script>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    let ageLabels = JSON.parse('<?= $ageLabels ?? '[]' ?>') || [];
                    let maleAgeData = JSON.parse('<?= $maleAgeData ?? '[]' ?>') || [];
                    let femaleAgeData = JSON.parse('<?= $femaleAgeData ?? '[]' ?>') || [];


                    let ctx = document.getElementById("ageGroupChart").getContext("2d");

                    new Chart(ctx, {
                        type: "bar",
                        data: {
                            labels: ageLabels,
                            datasets: [{
                                    label: "Male",
                                    data: maleAgeData,
                                    backgroundColor: "#067aff"
                                },
                                {
                                    label: "Female",
                                    data: femaleAgeData,
                                    backgroundColor: "#b5e4ff"
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: ""
                                    }
                                },
                                x: {
                                    title: {
                                        display: true,
                                        text: "Age Groups"
                                    }
                                }
                            }
                        }
                    });
                });
            </script>
            <script>
                let maleValue = "{{ $campaign->fb_male_audience }}";
                maleValue = parseInt(maleValue);
                let femaleValue = "{{ $campaign->fb_female_audience }}";
                femaleValue = parseInt(femaleValue);
                var xValues = ["Male", "Female"];
                var yValues = [maleValue, femaleValue];
                var barColors = [
                    "#067aff",
                    "#b5e4ff",
                ];
                new Chart("genderChart", {
                    type: "pie",
                    data: {
                        labels: xValues,
                        datasets: [{
                            backgroundColor: barColors,
                            data: yValues
                        }]
                    },
                    options: {
                        title: {
                            display: true,
                            text: "Audience"
                        }
                    }
                });

                const regionLabels = JSON.parse('<?= $regionLabels ?? '[]' ?>') || [];
                const regionData = JSON.parse('<?= $regionData ?? '[]' ?>') || [];

                const regionConfig = {
                    type: 'bar',
                    data: {
                        labels: regionLabels,
                        datasets: [{
                            label: 'Regional Data',
                            data: regionData,
                            backgroundColor: [
                                '#067aff',
                                '#83d5ff',
                                '#067aff',
                                '#83d5ff',
                                '#067aff',
                                '#83d5ff',
                                '#067aff'
                                // '#FF6384',
                                // '#36A2EB',
                                // '#4BC0C0',
                                // '#FFCE56',
                                // '#9966FF',
                                // '#FF9F40',
                                // '#00A8A8'
                            ],
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                };

                const myChart = new Chart(
                    document.getElementById('regionChart'),
                    regionConfig
                );
            </script>
        @endif
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const cpvInput = document.getElementById('cpv');
                const targetViewsInput = document.getElementById('target_views');
                const totalCostInput = document.getElementById('total_cost');

                function calculateTotal() {
                    const cpv = parseFloat(cpvInput.value) || 0;
                    const targetViews = parseInt(targetViewsInput.value) || 0;
                    const total = cpv * targetViews;
                    totalCostInput.value = total.toFixed(2);
                }

                if (cpvInput) {
                    cpvInput.addEventListener('input', calculateTotal);
                    cpvInput.addEventListener('change', calculateTotal);
                }

                if (targetViewsInput) {
                    targetViewsInput.addEventListener('input', calculateTotal);
                    targetViewsInput.addEventListener('change', calculateTotal);
                }

                calculateTotal();
            });
        </script>
    @endpush

@endsection
