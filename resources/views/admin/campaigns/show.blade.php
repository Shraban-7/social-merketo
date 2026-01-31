@extends('admin.layouts.app')
@section('title', 'Campaign Details')
@section('content')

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

@include('includes.admin.campaign.editModal')
@include('includes.admin.campaign.completeModal')
@include('includes.admin.campaign.deleteModal')

<div class="card shadow-none mb-3 border-0">
    <div class="card-body py-3 row">
        <div class="col-12 col-lg-8 card-separator">
            <div class="d-flex justify-content-between small">
                <span>#{{ $campaign->tracking_id }}</span>
                <div class="mb-3">
                    @if ($campaign->status == $running)
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal"
                        data-bs-target="#cmpCompleteModal">
                        <i class="bx bx-check me-1"></i>
                        Mark Complete
                    </button>
                    @endif
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#cmpEditModal">
                        <i class="bx bx-edit me-1"></i>
                        Edit
                    </button>
                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#cmpDeleteModal">
                        <i class="bx bx-trash me-1"></i>
                        Delete
                    </button>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <h5 class="mb-1 me-2">Campaign: {{ $campaign->name }}</h5>
                @if ($campaign->status == $pending)
                <span class="badge bg-warning">Pending</span>
                @elseif ($campaign->status == $running)
                <span class="badge bg-success">Running ({{ $campaign->progress }}%)</span>
                @elseif ($campaign->status == $approved)
                <span class="badge bg-primary">Approved</span>
                @elseif ($campaign->status == $cancelled)
                <span class="badge bg-danger">Cancelled</span>
                @elseif ($campaign->status == $completed)
                <span class="badge bg-light border text-dark">Completed</span>
                @endif

            </div>
            <span class="small">Start Date: {{ date('d-m-Y', strtotime($campaign->start_date)) }}</span>
            @if ($campaign->categories)
            <div class="small mt-2">
                <b>Category</b>:
                @foreach ($campaign->categories as $category)
                <span class="badge bg-light border text-dark mb-1">{{ $category->name }}</span>
                @endforeach
            </div>
            @endif
            @if ($campaign->negative_keywords)
            <p class="small my-1 text-danger"><b>Neagtive Keywords:</b> {{ $campaign->negative_keywords }}</p>
            @endif
            <div class="small mt-2">
                <b>Cost Per View (CPV):</b> {{ money($campaign->cpv) }} | 
                <b>CPV Type:</b> {{ $campaign->cpvTypeTitle }} | 
                <b>Target:</b> {{ number_format($campaign->target_views) }} views
            </div>
        </div>
        <div class="col-12 col-lg-4 ps-lg-6">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="mb-1">{{ $campaign->advertiser->organization_name }}</h5>
                    <x-table-user :user="$campaign->advertiser" />
                    @if ($campaign->files->count() > 0)
                    <button class="btn btn-dark btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#filesModal"><i
                            class="bx bx-file me-1"></i>Attachments ({{ $campaign->files->count() }})</button>
                    @include('includes.admin.campaign.filesModal')
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@if ($campaign->status == $pending)
<div class="card col-md-6">
    <div class="card-body">
        <h5 class="card-title">Campaign Approval</h5>
        <p class="card-text">
            This campaign has not been started yet, approve to get started or you can reject the request.
        </p>
        <div class="d-flex">
            <button class="btn btn-success me-1" data-bs-toggle="modal" data-bs-target="#approvalModal">
                <i class="bx bx-check me-1"></i>Approve
            </button>
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectedModal">
                <i class="bx bx-block me-1"></i>Reject
            </button>
        </div>
    </div>
</div>
@include('includes.admin.campaign.approveModal')
@include('includes.admin.campaign.rejectModal')
@endif
@if ($campaign->status == $cancelled)
<div class="card col-md-6">
    <div class="card-body">
        <h5 class="card-title">Campaign Approval</h5>
        <p class="card-text">
            This campaign has been rejected.
        </p>
    </div>
</div>
@endif


@if ($campaign->status == $approved || $campaign->status == $running || $campaign->status == $completed)

<div class="row mb-3 g-2">
    @foreach ($widgets as $widget)
    @if($widget['title'] != 'Campaigns')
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

<div class="d-flex justify-content-between align-items-center mb-2">
    <!-- <h5 class="mb-0">Insights</h5> -->
    <ul class="nav nav-pills mb-0" role="tablist">
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab"
                data-bs-target="#tab-fb-insights" aria-controls="tab-fb-insights" aria-selected="true"
                tabindex="-1">Facebook Insights</button>
        </li>
        <li class="nav-item" role="presentation">
            <button type="button" class="nav-link" role="tab" data-bs-toggle="tab"
                data-bs-target="#tab-yt-insights" aria-controls="tab-yt-insights" aria-selected="false">Youtube
                Insights</button>
        </li>
    </ul>

    <div>
        <button class="btn btn-primary btn-sm me-1" data-bs-toggle="modal" data-bs-target="#insightEditModal">
            <i class="bx bx-edit"></i> Edit
        </button>
        <a href="{{ route('admin.campaigns.report', $campaign->id) }}" class="btn btn-dark btn-sm">Report</a>
    </div>
</div>
<div class="card mb-3 tab-content">
    <div class="tab-pane fade active show" id="tab-fb-insights" role="tabpanel">
        <div class="card-widget-separator-wrapper">
            <div class="card-body card-widget-separator">
                <div class="row gy-4 gy-sm-1">
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-1 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->fb_impressions) }}</h4>
                                <p class="mb-0">Impressions</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-user bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none me-2">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-2 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->fb_views) }}</h4>
                                <p class="mb-0">Views</p>
                            </div>
                            <div class="avatar me-lg-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-file bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center border-end pb-4 pb-sm-0 card-widget-3">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->fb_fifteen_seconds_views) }}</h4>
                                <p class="mb-0">15s Views</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-check-double bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">{{ number_format($video_content_facebook) }}</h4>
                                <p class="mb-0">
                                    <a href="{{ route('admin.campaigns.contents', ['campaign' => $campaign->id]) }}?platform=facebook"
                                        class="link-primary">Contents</a>
                                </p>

                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-user bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body card-widget-separator border-top">
                <div class="row gy-4 gy-sm-1">
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-1 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->fb_likes) }}</h4>
                                <p class="mb-0">Likes</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-user bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none me-2">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-2 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->fb_comments) }}</h4>
                                <p class="mb-0">Comments</p>
                            </div>
                            <div class="avatar me-lg-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-file bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none">
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div
                            class="d-flex justify-content-between align-items-center border-end pb-4 pb-sm-0 card-widget-3">
                            <div>
                                <h4 class="mb-0">{{ money($campaign->cpm) }}</h4>
                                <p class="mb-0">CPM</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-check-double bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">{{ money($campaign->cpv) }}</h4>
                                <p class="mb-0">CPV</p>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-error-circle bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="tab-pane fade" id="tab-yt-insights" role="tabpanel">
        <div class="card-widget-separator-wrapper">
            <div class="card-body card-widget-separator">
                <div class="row gy-4 gy-sm-1">
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">{{ number_format($video_content_youtube) }}</h4>
                                <p class="mb-0">
                                    <a href="{{ route('admin.campaigns.contents', ['campaign' => $campaign->id]) }}?platform=youtube"
                                        class="link-primary">Contents</a>
                                </p>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-user bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-2 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->yt_views) }}</h4>
                                <p class="mb-0">Views</p>
                            </div>
                            <div class="avatar me-lg-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-file bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none">
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-1 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->yt_likes) }}</h4>
                                <p class="mb-0">Likes</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-user bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none me-2">
                    </div>
                </div>
            </div>
            <div class="card-body card-widget-separator border-top">
                <div class="row gy-4 gy-sm-1">
                    <div class="col-sm-6 col-lg-4">
                        <div
                            class="d-flex justify-content-between align-items-center card-widget-2 border-end pb-4 pb-sm-0">
                            <div>
                                <h4 class="mb-0">{{ number_format($campaign->yt_comments) }}</h4>
                                <p class="mb-0">Comments</p>
                            </div>
                            <div class="avatar me-lg-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-file bx-26px"></i>
                                </span>
                            </div>
                        </div>
                        <hr class="d-none d-sm-block d-lg-none">
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div
                            class="d-flex justify-content-between align-items-center border-end pb-4 pb-sm-0 card-widget-3">
                            <div>
                                <h4 class="mb-0">{{ money($campaign->cpm) }}</h4>
                                <p class="mb-0">CPM</p>
                            </div>
                            <div class="avatar me-sm-2">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-check-double bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h4 class="mb-0">{{ money($campaign->cpv) }}</h4>
                                <p class="mb-0">CPV</p>
                            </div>
                            <div class="avatar">
                                <span class="avatar-initial rounded bg-label-secondary text-heading">
                                    <i class="bx bx-error-circle bx-26px"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 col-xxl-4 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Publishers ({{ $selected_publishers->count() }})</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#publisherAddModal"><i class="bx bx-plus"></i> Add</button>
                </div>
            </div>
            <div class="card-body" style="max-height: 250px; overflow-y:scroll;">
                <ul class="list-group list-group-flush">
                    @foreach ($selected_publishers as $publisher)
                    <li class="list-group-item">
                        <div class="d-flex">
                            <x-avatar :src="$publisher->avatar" />
                            <div class="ms-2">
                                <a href="{{ route('admin.users.show', $publisher->username) }}"
                                    class="fw-bold link-primary small pname">
                                    {{ $publisher->name }}
                                </a>
                                <div class="small">
                                    @foreach ($publisher->categories as $category)
                                    {{ $category->name }}@if (!$loop->last)
                                    ,
                                    @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xxl-4 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Hook Rate, Hold Rate, VCR</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#rateEditModal"><i class="bx bx-edit"></i> Edit</button>
                </div>
            </div>
            <div class="card-body">
                <div>
                    <div class="d-flex justify-content-between mb-2">
                        <p class="fw-medium mb-0 text-heading">Hook Rate</p>
                        <small>{{ $campaign->hook_rate }}%</small>
                    </div>
                    <div class="progress w-100" style="height: 8px;">
                        <div class="progress-bar" style="width: {{ $campaign->hook_rate }}%"
                            aria-valuenow="{{ $campaign->hook_rate }}%" aria-valuemin="0" aria-valuemax="100">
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
                            aria-valuenow="{{ $campaign->hold_rate }}%" aria-valuemin="0" aria-valuemax="100">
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
    <div class="col-md-6 col-xxl-4 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Audience</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#genderEditModal"><i class="bx bx-edit"></i> Edit</button>
                </div>
            </div>
            <div class="card-body d-flex justify-content-center">
                <div style="width:260px;">
                    <canvas id="genderChart"></canvas>
                    <div class="d-flex justify-content-between pb-3 mb-3">
                        <span class="small">Male: <b>{{ $campaign->fb_male_audience }}%</b></span>
                        <span class="small">Female: <b>{{ $campaign->fb_female_audience }}%</b></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    if (isset($running) && $campaign->status == $running || $campaign->status == $completed) {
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
    <div class="col-md-6 col-xxl-4 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Audience Age Group</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#ageGroupEditModal"><i class="bx bx-edit"></i> Edit</button>
                </div>
            </div>
            <div class="card-body d-flex justify-content-center">
                <canvas id="ageGroupChart"></canvas>
            </div>
        </div>
    </div>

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
    <div class="col-md-6 col-xxl-4 mb-3">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Region</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#regionEditModal"><i class="bx bx-edit"></i> Edit</button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="regionChart"></canvas>
            </div>
        </div>
    </div>
</div>

@include('includes.admin.campaign.insightEditModal')

@include('includes.admin.campaign.publisherAddModal')

@include('includes.admin.campaign.rateEditModal')

@include('includes.admin.campaign.regionEditModal')

@include('includes.admin.campaign.genderEditModal')
@include('includes.admin.campaign.ageGroupEditModal')
@endif

@push('scripts')
@if ($campaign->status == $running || $campaign->status == $completed)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    const regionLabels = JSON.parse('<?= $regionLabels ?? "[]" ?>') || [];
    const regionData = JSON.parse('<?= $regionData ?? "[]" ?>') || [];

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
    $(document).on('input change', '#cpv, #target_views', function() {
        const cpv = parseFloat($('#cpv').val()) || 0;
        const targetViews = parseInt($('#target_views').val()) || 0;
        const total = cpv * targetViews;
        $('#total_cost').prop('disabled', false).val(total.toFixed(2)).prop('disabled', true);
        $('#total_cost_val').val(total.toFixed(2));
    });
</script>
@if ($campaign->status == $pending)
<script>
    $(document).ready(function() {
        $('#cpv1, #target_views1').on('input change', function() {
            const cpv1 = parseFloat($('#cpv1').val()) || 0;
            const targetViews1 = parseInt($('#target_views1').val()) || 0;
            const total1 = cpv1 * targetViews1;
            $('#total_cost1').val(total1.toFixed(2));
            $('#total_cost_val1').val(total1.toFixed(2));
        });
    });
</script>
@endif
@endpush

@endsection