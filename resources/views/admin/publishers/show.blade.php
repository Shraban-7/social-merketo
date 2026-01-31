@extends('admin.layouts.app')
@section('title', 'Profile')
@section('content')

@php
use App\Enums\PlatformType;
@endphp

<div class="mb-3">
    <div class="main-body">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-column align-items-center text-center">
                            <img src="{{ $user->avatar }}" alt="Admin" class="rounded-circle p-1 bg-primary"
                                width="110">
                            <div class="mt-3">
                                <div class="d-flex align-items-center">
                                    <h4 class="mb-0 me-1">{{ $user->name }}</h4>
                                    <a class="btn btn-sm border btn-light"
                                        href="{{ route('admin.publishers.edit', $user->username) }}" target="_blank"><i
                                            class="bx bx-edit"></i></a>
                                </div>
                                <p class="small mb-2">@<a
                                        href="{{ route('admin.users.show', $user->username) }}">{{ $user->username }}</a>
                                </p>
                                <span class="badge bg-primary mb-2">Publisher Account</span>
                            </div>
                        </div>
                        @if(auth()->user()->user_type == 'Admin')
                        <div class="text-center mt-2">
                            <div class="alert alert-warning" role="alert">
                                <form action="{{ route('admin.publishers.delete', $user->id) }}" method="POST">
                                    @CSRF
                                    <button type="submit" class="btn btn-danger btn-sm mb-2" onclick="return confirm('Are you sure?')">DELETE ACCOUNT</button>
                                </form>
                                <strong>Warning: </strong>All contents, channels and data associated with this account will be deleted
                            </div>
                        </div>
                        @endif
                        <hr class="my-4">
                        <ul class="list-group list-group-flush">
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                                <h6 class="mb-0"><i class="bx bx-envelope"></i> Email</h6>
                                <span class="text-secondary">{{ $user->email }}</span>
                            </li>
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                                <h6 class="mb-0"><i class="bx bx-phone"></i> Phone</h6>
                                <span class="text-secondary">{{ $user->phone }}</span>
                            </li>
                            <li
                                class="list-group-item d-flex justify-content-between align-items-center flex-wrap px-0">
                                <h6 class="mb-0"><i class="bx bx-calendar"></i> Joined</h6>
                                <span class="text-secondary">{{ $user->created_at->format('d M Y') }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-primary h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-primary"><i
                                                class="bx bxs-grid-alt"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['campaigns'] }}</h4>
                                </div>
                                <p class="mb-0">Campaigns</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-warning h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-warning"><i
                                                class="bx bxs-grid-alt"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['contents'] }}</h4>
                                </div>
                                <p class="mb-0">Contents</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-danger h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-warning"><i
                                                class="bx bxs-show"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['views'] }}</h4>
                                </div>
                                <p class="mb-0">Views</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-danger h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-success"><i
                                                class="bx bxs-show"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['fifteen_seconds_views'] }}</h4>
                                </div>
                                <p class="mb-0">15s Views</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-info h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-primary"><i
                                                class="bx bxs-like"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['likes'] }}</h4>
                                </div>
                                <p class="mb-0">Likes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 mb-3">
                        <div class="card card-border-shadow-danger h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar me-4">
                                        <span class="avatar-initial rounded bg-label-warning"><i
                                                class="bx bxs-comment"></i></span>
                                    </div>
                                    <h4 class="mb-0">{{ $counts['comments'] }}</h4>
                                </div>
                                <p class="mb-0">Comments</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Pages/Channels</h5>
                <div>
                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createPageModal"><i
                            class="bx bx-plus me-1"></i>Add</button>
                </div>
            </div>
            <div class="card-body">
                <div class="list-group">
                    @foreach ($channels as $channel)
                    <div class="list-group-item list-group-item-action d-flex align-items-center cursor-pointer">
                        <img src="{{ $channel->avatar }}" alt="User Image" class="rounded-circle me-3"
                            width="38">
                        <div class="w-100">
                            <div class="d-flex justify-content-between">
                                <div class="user-info">
                                    <h6 class="mb-1 fw-normal">{{ $channel->name }}</h6>
                                    <small class="text-muted">Added:
                                        {{ $channel->updated_at->diffForHumans() }}</small>
                                </div>
                                <div>
                                    <button class="btn btn-light btn-sm border" data-bs-toggle="modal" data-bs-target="#channelEditModal{{$channel->id}}">
                                        <i class="bx bx-edit"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @include('admin.includes.channel-edit-modal')

                    @endforeach
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 mb-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Recent Uploads</h5>
            </div>
            <div class="card-body">
                @foreach ($last_uploads as $last_upload)
                <div class="d-flex align-items-center border-bottom py-2">
                    <img src="{{ $last_upload->thumbnail }}" alt="thumbnail" class="me-2" width="64">
                    <div class="w-100">
                        <div class="d-flex justify-content-between">
                            <div class="user-info">
                                <h6 class="mb-1 fw-normal">{{ $last_upload->title }}</h6>
                                <small class="text-muted">Added: {{ $last_upload->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@include('admin.includes.channel-create-modal')


@push('scripts')
<script>
    document.getElementById('platformSelect').addEventListener('change', function() {
        var selectedPlatform = this.value;
        var managerField = document.getElementById('managerAccountIdField');

        console.log(selectedPlatform);

        if (selectedPlatform === "{{ PlatformType::FACEBOOK }}") {
            managerField.style.display = 'block';
        } else {
            managerField.style.display = 'none';
        }
    });
</script>
@endpush


@endsection