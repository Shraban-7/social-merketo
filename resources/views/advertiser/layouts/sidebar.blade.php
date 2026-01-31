<?php
$route = request()->route()->getName();
$user = auth()->user();
$notificationCount = $user->unreadNotificationCount;
?>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('advertiser.dashboard') }}" class="app-brand-link">
            <img src="{{ storage_url('images/logo.png') }}" alt="logo" height="72">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        <li class="menu-item {{ $route == 'advertiser.dashboard' ? 'active' : '' }}">
            <a href="{{ route('advertiser.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'advertiser.campaigns.index' ? 'active' : '' }}">
            <a href="{{ route('advertiser.campaigns.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div>Campaigns</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'advertiser.campaigns.create' ? 'active' : '' }}">
            <a href="{{ route('advertiser.campaigns.create') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div>Create Campaign</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'advertiser.profile.index' ? 'active' : '' }}">
            <a href="{{ route('advertiser.profile.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div>Profile</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'notifications.index' ? 'active' : '' }}">
            <a href="{{ route('notifications.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-bell"></i>
                <div>
                    Notifications
                    <span id="notificationCount"
                        class="badge bg-danger {{ $notificationCount == 0 ? 'd-none' : '' }}">{{ $notificationCount }}</span>
                </div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'logout' ? 'active' : '' }}">
            <a href="{{ route('logout') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-power-off"></i>
                <div>Logout</div>
            </a>
        </li>
    </ul>
</aside>