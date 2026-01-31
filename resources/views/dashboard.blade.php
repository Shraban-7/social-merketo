@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="d-flex justify-content-between align-items-end mb-3">
    <h5 class="mb-0">Dashboard</h5>
    <a href="{{ route('campaigns.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus"></i> Start Campaign</a>
</div>

<div class="row">
    <div class="col-12 col-md-6 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Spent</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-cash-coin"></i></h3>
                </div>
                <h3>৳2,35,000</h3>
                <span class="text-muted">All campaigns</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Campaigns</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-card-checklist"></i></h3>
                </div>
                <h3>15</h3>
                <span class="text-muted">Total</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Channels</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-person-video"></i></h3>
                </div>
                <h3>55</h3>
                <span class="text-muted">Associated</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Contents</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-play-btn"></i></h3>
                </div>
                <h3>300+</h3>
                <span class="text-muted">All channels</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Views</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-eye"></i></h3>
                </div>
                <h3>5M+</h3>
                <span class="text-muted">10,23,456 Total</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Likes</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-hand-thumbs-up"></i></h3>
                </div>
                <h3>600K+</h3>
                <span class="text-muted">6,12,345 Total</span>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <p class="text-muted mb-0">Comments</p>
                    <h3 class="text-primary mb-0"><i class="bi bi-chat-left"></i></h3>
                </div>
                <h3>50K+</h3>
                <span class="text-muted">50,123 Total</span>
            </div>
        </div>
    </div>
</div>



<!-- <h5 class="mb-3">Ongoing Campaign</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="bg-white border rounded p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fs-6 fw-bold text-dark mb-0">Bkash TVC Promotion</p>
                    <p class="text-muted small mb-0">Started: 3 days ago</p>
                    <div class="d-flex small">
                        <span class="me-2"><i class="bi bi-eye-fill me-1"></i>{{ $summary['views'] }}</span>
                        <span class="me-2"><i class="bi bi-hand-thumbs-up-fill me-1"></i>{{ $summary['likes'] }}</span>
                        <span class="me-2"><i class="bi bi-chat-left-fill me-1"></i>{{ $summary['comments'] }}</span>
                    </div>
                </div>
                <div class="text-end">
                    <p class="mb-2">Tracking ID: <span>#{{ time() }}</p>
                    <a href="{{ route('campaigns.show') }}" class="btn btn-primary btn-sm">See Details</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="bg-white border rounded p-3">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="fs-6 fw-bold text-dark mb-0">Unilever TVC</p>
                    <p class="text-muted small mb-0">Started: 15 days ago</p>
                    <div class="d-flex small">
                        <span class="me-2"><i class="bi bi-eye-fill me-1"></i>{{ $summary['views'] }}</span>
                        <span class="me-2"><i class="bi bi-hand-thumbs-up-fill me-1"></i>{{ $summary['likes'] }}</span>
                        <span class="me-2"><i class="bi bi-chat-left-fill me-1"></i>{{ $summary['comments'] }}</span>
                    </div>
                </div>
                <div class="text-end">
                    <p class="mb-2">Tracking ID: <span>#{{ time() }}</p>
                    <a href="{{ route('campaigns.show') }}" class="btn btn-primary btn-sm">See Details</a>
                </div>
            </div>
        </div>
    </div>
</div> -->

<a href="{{ route('campaigns.index') }}">See Campaigns</a>

@endsection