@extends('advertiser.layouts.app')
@section('title', 'Campaigns')
@section('content')

    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0"><span class="fw-normal">Campaigns</span></h4>
    </div>

    <form action="{{ route('advertiser.campaigns.index') }}" method="get">
        <div class="row mb-3">
            <div class="col-12">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bx bx-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 border-end-0" placeholder="Tracking id"
                        name="tracking_id" value="{{ request('tracking_id') }}">
                    <button type="submit" class="input-group-text text-primary">
                        Search
                    </button>
                </div>
            </div>
        </div>
    </form>

    <div class="row">
        @foreach ($campaigns as $campaign)
            <div class="col-12 mb-3">
                <a href="{{ route('advertiser.campaigns.show', $campaign->id) }}" class="text-decoration-none">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="content-left">
                                    <small class="text-muted">#{{ $campaign->tracking_id }}</small>
                                    <h5 class="fw-bold">{{ $campaign->name }}</h5>
                                </div>
                                <div class="d-flex align-items-center">
                                    <p class="mb-0">
                                        @if ($campaign->status == \App\Models\Campaign::PENDING)
                                            <span class="badge text-white bg-warning">
                                                <i class="bx bx-error mb-1"></i> Pending
                                            </span>
                                        @elseif ($campaign->status == \App\Models\Campaign::RUNNING)
                                            <span class="gap-2 text-primary">
                                                <i class="bx bx-time mb-1 me-1"></i>{{ $campaign->remaining_days }} Days
                                                remaining
                                            </span>
                                        @elseif ($campaign->status == \App\Models\Campaign::APPROVED)
                                            <span class="badge bg-primary text-white">
                                                <i class="bx bx-check-circle mb-1"></i> Approved
                                            </span>
                                        @elseif ($campaign->status == \App\Models\Campaign::CANCELLED)
                                            <span class="badge bg-danger text-white">
                                                <i class="bx bx-x-circle mb-1"></i> Cancelled
                                            </span>
                                        @elseif ($campaign->status == \App\Models\Campaign::COMPLETED)
                                            <span class="badge bg-light text-dark">
                                                <i class="bx bx-check-circle mb-1"></i> Completed
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <div class="progress" role="progressbar" aria-label="Campaign Progress"
                                aria-valuenow="{{ $campaign->progress }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $campaign->progress }}%;"></div>
                            </div>
                            <p class="mt-2">{{ $campaign->progress }}% complete</p>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    {{ $campaigns->links() }}
@endsection
