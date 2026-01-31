@extends('admin.layouts.app')
@section('title', 'Campaigns')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="mb-0">Campaigns</h4>
        <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight"
            aria-controls="offcanvasRight">
            <i class="bx bx-filter"></i> Filter
        </button>
    </div>

    <div class="table-responsive text-nowrap">
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>advertiser</th>
                    <th>Package</th>
                    <th>Start Date | End Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($campaigns as $campaign)
                    <tr>
                        <td>
                            <strong>{{ $campaign->name }}</strong><br>
                            <small>#{{ $campaign->tracking_id }}</small>
                        </td>
                        <td><x-table-user :user="$campaign->advertiser" /></td>
                        <td>
                            <strong>{{ $campaign->package->name }}</strong> <br>
                            <span class="small">{{ money($campaign->price) }} /
                                @if ($campaign->duration)
                                {{ $campaign->duration }}
                                @else
                                {{ $campaign->package->duration }}
                                @endif
                                 days</span>
                        </td>
                        <td>
                            {{ $campaign->start_date->format('d/m/y') }} | {{ $campaign->end_date?->format('d/m/y') }}
                            <span class="small text-muted d-block">Created: {{ $campaign->created_at->format('d/m/y h:ia') }}</span>
                        </td>

                        <td>
                            @if ($campaign->status == \App\Models\Campaign::PENDING)
                                <span class="badge bg-warning">Pending</span>
                            @elseif ($campaign->status == \App\Models\Campaign::RUNNING)
                                <span class="badge bg-success">Running</span>
                            @elseif ($campaign->status == \App\Models\Campaign::APPROVED)
                                <span class="badge bg-primary">Approved</span>
                            @elseif ($campaign->status == \App\Models\Campaign::CANCELLED)
                                <span class="badge bg-danger">Cancelled</span>
                            @elseif ($campaign->status == \App\Models\Campaign::COMPLETED)
                                <span class="badge bg-light border text-dark">Completed</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex">
                                <a href="{{ route('admin.campaigns.show', $campaign->id) }}"
                                    class="btn btn-primary btn-sm"><i class="bx bx-show me-1"></i>Details</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{ $campaigns->links() }}

    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasRightLabel">Filter</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <form action="">
                <div class="row">
                    <div class="col-12 mb-3">
                        <label>Tracking ID</label>
                        <input type="text" class="form-control" name="tracking_id" placeholder="Tracking ID"
                            value="{{ request('tracking_id') }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Campaign Name</label>
                        <input type="text" class="form-control" name="name" placeholder="Campaign Name"
                            value="{{ request('name') }}">
                    </div>
                    <div class="col-12 mb-3">
                        <label>Package</label>
                        <select name="package" class="form-select">
                            <option value="">--Select Package--</option>
                            @foreach ($packages as $package)
                                <option value="{{ $package->id }}"
                                    {{ request('package') == $package->id ? 'selected' : '' }}>
                                    {{ $package->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option>--Select Status--</option>
                            <option value="{{ $is_pending }}"
                                {{ request('status') == $is_pending ? 'selected' : '' }}>Pending</option>
                            <option value="{{ $is_approve }}"
                                {{ request('status') == $is_approve ? 'selected' : '' }}>Approved</option>
                            <option value="{{ $is_running }}"
                                {{ request('status') == $is_running ? 'selected' : '' }}>Running</option>
                            <option value="{{ $is_completed }}"
                                {{ request('status') == $is_completed ? 'selected' : '' }}>Completed</option>
                            <option value="{{ $is_cancelled }}"
                                {{ request('status') == $is_cancelled ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="row g-1">
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ url(request()->path()) }}" class="btn btn-secondary w-100">Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

@endsection
