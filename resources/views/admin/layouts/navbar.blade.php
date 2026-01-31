<?php
$user = auth()->user();
$notifications = \App\Models\Notification::where('user_id', $user->id)
    ->latest()
    ->limit(5)
    ->get();
$apkLink = getApkLink();
?>

<style>
    .dropdown-notification-list {
        height: auto;
        max-height: 500px;
        overflow-x: hidden;
    }

    .notification-menu {
        min-width: 400px;
    }
</style>

<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
    id="layout-navbar">
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
        </a>
    </div>

    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
        <div>
            @if ($user->user_type == \App\Enums\UserType::ADMIN->value)
            <div class="input-group input-group-sm">
                <span class="input-group-text">App Link</span>
                <input type="text" class="form-control" readonly value="{{ $apkLink }}">
                <button class="btn btn-light border copyBtn" title="Copy Link" data-copytext="{{ $apkLink }}">
                    <i class="menu-icon tf-icons bx bx-copy bx-xs"></i>
                </button>
                <a class="btn btn-light border" href="{{ $apkLink }}" title="Download"><i class="menu-icon bx bx-download bx-xs"></i></a>
            </div>
            @else
            <div id="clock">{{ date('l, F d, h:i:s A') }}</div>
            @endif

        </div>

        <ul class="navbar-nav flex-row align-items-center ms-auto">
            <!-- User -->
            <!-- Notification -->
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown me-3 me-xl-2">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown"
                    data-bs-auto-close="outside" aria-expanded="false">
                    <span class="position-relative">
                        <i class="bx bx-bell"></i>
                        <span class="badge rounded-pill bg-danger badge-dot badge-notifications border"></span>
                    </span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end p-0 notification-menu">
                    <li class="dropdown-menu-header border-bottom">
                        <div class="dropdown-header d-flex align-items-center py-3">
                            <h6 class="mb-0 me-auto">Notifications</h6>
                        </div>
                    </li>

                    @if ($notifications->isNotEmpty())
                    @foreach ($notifications as $notification)
                    <li class="dropdown-notifications-list scrollable-container border-bottom">
                        <ul class="list-group list-group-flush">
                            <div
                                class="list-group-item list-group-item-action {{ $notification->is_read == 0 ? '' : 'active' }}"
                                aria-current="true">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $notification->title }}</h6>
                                    <small>{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</small>
                                </div>
                                <small class="mb-1">{{ $notification->body }}</small>
                            </div>
                        </ul>
                    </li>
                    @endforeach
                    <li class="">
                        <div class="d-grid p-4">
                            <a class="link-primary" href="{{ route('notifications.index') }}">
                                <small class="align-middle">View all notifications</small>
                            </a>
                        </div>
                    </li>
                    @else
                    <li class="dropdown-notifications-list scrollable-container">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item text-center py-4">
                                <p class="mt-2 text-body">No notifications</p>
                            </div>
                        </div>
                    </li>
                    @endif


                </ul>
            </li>
            <!-- Notification -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
                    <div class="avatar avatar-online rounded-circle border bg-secondary">
                        <img src="{{ $user->avatar }}" alt class="w-px-40 h-auto rounded-circle" />
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online rounded-circle border bg-secondary">
                                        <img src="{{ $user->avatar }}" alt class="w-px-40 h-auto rounded-circle" />
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block">{{ $user->name }}</span>
                                    <small class="text-muted">{{ $user->user_type }}</small>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="bx bx-user me-2"></i>
                            <span class="align-middle">My Profile</span>
                        </a>
                    </li>
                    <!-- <li>
                        <a class="dropdown-item" href="#">
                            <i class="bx bx-cog me-2"></i>
                            <span class="align-middle">Settings</span>
                        </a>
                    </li> -->
                    <!-- <li>
                        <a class="dropdown-item" href="#">
                            <span class="d-flex align-items-center align-middle">
                                <i class="flex-shrink-0 bx bx-credit-card me-2"></i>
                                <span class="flex-grow-1 align-middle">Billing</span>
                                <span class="flex-shrink-0 badge badge-center rounded-pill bg-danger w-px-20 h-px-20">4</span>
                            </span>
                        </a>
                    </li> -->
                    <li>
                        <div class="dropdown-divider"></div>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ route('logout') }}">
                            <i class="bx bx-power-off me-2"></i>
                            <span class="align-middle">Log Out</span>
                        </a>
                    </li>
                </ul>
            </li>
            <!--/ User -->
        </ul>
    </div>
</nav>