@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="row">
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Advertisers</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['advertisers'] }}</h4>
                        </div>
                        <span>Total</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-user-check bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Publishers</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['publishers'] }}</h4>
                        </div>
                        <span>Total</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-user-circle bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Channels</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['channels'] }}</h4>
                        </div>
                        <span>Total</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-tv bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Contents</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['contents'] }}</h4>
                        </div>
                        <span>Total</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-video bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Campaigns</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['campaigns'] }}</h4>
                        </div>
                        <span>Total</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-grid-alt bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Campaigns</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['pending_campaigns'] }}</h4>
                        </div>
                        <span>Pending</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-warning rounded p-2">
                            <i class="bx bx-grid-alt bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Campaigns</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['running_campaigns'] }}</h4>
                        </div>
                        <span>Running</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-success rounded p-2">
                            <i class="bx bx-grid-alt bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div class="card-info">
                        <p class="text-heading mb-1">Campaigns</p>
                        <div class="d-flex align-items-center mb-1">
                            <h4 class="card-title mb-0 me-2">{{ $count['complete_campaigns'] }}</h4>
                        </div>
                        <span>Completed</span>
                    </div>
                    <div class="card-icon">
                        <span class="badge bg-label-primary rounded p-2">
                            <i class="bx bx-check bx-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title m-0 me-2">Campaigns</h5>
            </div>
            <div class="card-body">
                <ul class="p-0 m-0">
                    @foreach ($campaigns as $campaign)
                    <li class="d-flex align-ites-center mb-4 pb-1 border-bottom" style="position: relative;">
                        <div class="me-2">
                            <span class="badge bg-label-primary rounded-circle p-2">
                                <i class="bx bx-right-top-arrow-circle bx-md"></i>
                            </span>
                        </div>
                        <div class="row w-100 align-items-center">
                            <div class="col-9">
                                <div class="me-2">
                                    <h6 class="mb-1">{{ $campaign->name }}</h6>
                                    <p class="mb-0">#{{ $campaign->tracking_id }}</p>
                                </div>
                            </div>
                            <div class="col-3 text-end">
                                <a href="{{ route('admin.campaigns.show',$campaign->id)}}" class="btn btn-sm btn-icon btn-label-secondary">
                                    <i class="bx bx-chevron-right scaleX-n1-rtl"></i>
                                </a>
                            </div>
                        </div>
                        <div class="resize-triggers">
                            <div class="expand-trigger">
                                <div style="width: 320px; height: 68px;"></div>
                            </div>
                            <div class="contract-trigger"></div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card h-100">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">Campaign Distribution</h5>
            </div>
            <div class="card-body d-flex justify-content-center">
                <div>
                    <canvas id="campaignChart" style="width:100%;max-width:600px"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
$chartData = [
    'Running' => $count['running_campaigns'],
    'Pending' => $count['pending_campaigns'],
    'Cancelled' => $count['cancelled_campaigns'],
    'Completed' => $count['complete_campaigns'],
];
$total = array_sum($chartData);
$total = ($total == 0) ? 100 : $total;
$xValues = array_keys($chartData);
$yValues = array_map(function ($value) use ($total) {
    return round(($value / $total) * 100, 2);
}, $chartData);
$xValuesJson = json_encode($xValues);
$yValuesJson = json_encode(array_values($yValues));
?>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const xValues = <?php echo $xValuesJson; ?>;
    const yValues = <?php echo $yValuesJson; ?>;
    //const barColors = ["#4CAF50", "#FFC107", "#F44336", "#2196F3"];
    //const barColors = ["#134995", "#83d5ff", "#d7efff", "#067aff"];
    const barColors = ["#133b5e", "#cd0067", "#800000", "#2067a5"];
    new Chart("campaignChart", {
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
                text: "Campaign Distribution"
            }
        }
    });
</script>

@endpush

@endsection
