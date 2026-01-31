@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="row mb-6 g-6">
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ $count['campaigns'] }}</h5>
                        <small>Campaigns</small>
                    </div>
                    <span class="badge bg-label-primary rounded-circle p-2">
                        <i class="bx bx-grid-alt bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ $count['channels'] }}</h5>
                        <small>Channels</small>
                    </div>
                    <span class="badge bg-label-success rounded-circle p-2">
                        <i class="bx bx-grid-alt bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ $count['contents'] }}</h5>
                        <small>Contents</small>
                    </div>
                    <span class="badge bg-label-danger rounded-circle p-2">
                        <i class="bx bx-video bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ format_number($count['views']) }}</h5>
                        <small>Views</small>
                    </div>
                    <span class="badge bg-label-info rounded-circle p-2">
                        <i class="bx bx-show bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ format_number($count['likes']) }}</h5>
                        <small>Likes</small>
                    </div>
                    <span class="badge bg-label-info rounded-circle p-2">
                        <i class="bx bx-like bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-4 mb-3">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="content-left">
                        <h5 class="mb-1">{{ format_number($count['comments']) }}</h5>
                        <small>Comments</small>
                    </div>
                    <span class="badge bg-label-info rounded-circle p-2">
                        <i class="bx bx-comment bx-lg"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<h5 class="mb-2">Campaigns</h5>
<div class="row">
    <div class="col-md-12">
        <div class="row">
            @foreach ($campaigns->take(8) as $campaign)
            <div class="col-12 col-xl-3 mb-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">#{{ $campaign->tracking_id }}</small>
                        <h5 class="card-title">{{ $campaign->name }}</h5>
                        <a href="{{ route('publisher.campaigns.show', $campaign->id) }}" class="btn btn-primary btn-sm"><i class="bx bx-plus me-1"></i>Add Content</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @if($contents->count())
    <div class="col-md-12 mb-3">
        <div class="card">
            <h5 class="card-header">Recent Uploads</h5>
            <div class="card-body">
                @foreach ($contents as $content)
                <div class="d-flex align-items-center border-bottom py-2">
                    <img src="{{ $content->thumbnail }}" alt="thumbnail" height="64">
                    <div class="ms-2">
                        <h6 class="mb-2">{{ $content->title }}</h6>
                        <p class="m-0 small">{{ $content->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
