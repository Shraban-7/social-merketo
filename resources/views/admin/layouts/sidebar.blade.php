<?php

use App\Enums\UserType;
use App\Models\PublisherChannel;

$route = request()->route()->getName();
$user = auth()->user();
if ($user->user_type == UserType::PUBLISHER->value) {
    $expiredPages = PublisherChannel::expired()
        ->where('user_id', $user->id)
        ->where('platform', FACEBOOK)
        ->count();
} else {
    $expiredPages = PublisherChannel::expired()
        ->where('platform', FACEBOOK)
        ->count();
}

$notificationCount = $user->unreadNotificationCount;
?>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="/" class="app-brand-link">
            <img src="{{ storage_url('images/logo.png') }}" alt="logo" height="72">
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    @if ($user->user_type == \App\Enums\UserType::ADMIN->value)
    <ul class="menu-inner py-1">

        <li class="menu-item {{ $route == 'admin.dashboard' ? 'active' : '' }}">
            <a href="{{ route('admin.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.campaigns.*') ? 'active' : '' }}">
            <a href="{{ route('admin.campaigns.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div>Campaigns</div>
            </a>
        </li>

        <li class="menu-item {{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">
            <a href="{{ route('admin.packages.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div>Packages</div>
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

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Users</span>
        </li>

        @if ($user->can('advertisers.index'))
        <li class="menu-item {{ $route == 'admin.advertisers.index' ? 'active' : '' }}">
            <a href="{{ route('admin.advertisers.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div>Advertisers</div>
            </a>
        </li>
        @endif

        @if ($user->can('publishers.index'))
        <li class="menu-item {{ $route == 'admin.publishers.index' ? 'active' : '' }}">
            <a href="{{ route('admin.publishers.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div>Publishers</div>
            </a>
        </li>
        @endif

        @if ($user->can('roles.index'))
        <li class="menu-item {{ request()->routeIs('admin.roles.index') ? 'active' : '' }}">
            <a href="{{ route('admin.roles.index') }}"
                class="menu-link {{ $route == 'admin.rolesPermissions.index' ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-lock"></i>
                <div data-i18n="Roles">Roles & Permission</div>
            </a>
        </li>
        @endif

        @if ($user->can('users.index'))
        <li class="menu-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}">
            <a href="{{ route('admin.users.index') }}"
                class="menu-link {{ $route == 'admin.users.index' ? 'active' : '' }}">
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div data-i18n="Users">Admins</div>
            </a>
        </li>
        @endif

        <!-- <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Channels</span>
        </li> -->

        <!-- <li class="menu-item {{ $route == 'admin.publishers.index' ? 'active' : '' }}">
            <a href="{{ route('admin.publishers.index') }}" class="menu-link">
                <i class="menu-icon bx bxl-facebook"></i>
                <div>Facebook</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'admin.publishers.index' ? 'active' : '' }}">
            <a href="{{ route('admin.publishers.index') }}" class="menu-link">
                <i class="menu-icon bx bxl-youtube"></i>
                <div>YouTube</div>
            </a>
        </li> -->

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">Others</span>
        </li>

        <li class="menu-item {{ $route == 'admin.contentCategories.index' ? 'active' : '' }}">
            <a href="{{ route('admin.contentCategories.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cube-alt"></i>
                <div>Categories</div>
            </a>
        </li>

        @if ($user->can('channels.index'))
        <!-- <li class="menu-item {{ $route == 'admin.channels.index' ? 'active' : '' }}">
                    <a href="{{ route('admin.channels.index') }}" class="menu-link">
                        <i class="menu-icon bx bx-tv"></i>
                        <div>Channels</div>
                    </a>
                </li> -->
        @endif

        <li class="menu-item {{ $route == 'admin.settings.index' ? 'active' : '' }}">
            <a href="{{ route('admin.settings.index') }}" class="menu-link">
                <i class="menu-icon bx bx-cog"></i>
                <div>Settings</div>
            </a>
        </li>

        <li class="menu-item {{ $route == 'admin.pages.index' ? 'active' : '' }}">
            <a href="{{ route('admin.pages.index') }}" class="menu-link">
                <i class="menu-icon bx bxl-facebook"></i>
                <div>Pages
                    @if ($expiredPages > 0)
                    <span class="badge bg-danger">{{ $expiredPages }}</span>
                    @endif
                </div>
            </a>
        </li>

        @if ($user->can('fb-accounts.index'))
        <li class="menu-item {{ $route == 'admin.facebookManagerAccounts.index' ? 'active' : '' }}">
            <a href="{{ route('admin.facebookManagerAccounts.index') }}" class="menu-link">
                <i class="menu-icon bx bxl-facebook"></i>
                <div>Manager Accounts</div>
            </a>
        </li>
        @endif

        <li class="menu-item {{ $route == 'admin.tutorials.index' ? 'active' : '' }}">
            <a href="{{ route('admin.tutorials.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book"></i>
                <div>Tutorials</div>
            </a>
        </li>
    </ul>
    @endif

    @if ($user->user_type == \App\Enums\UserType::PUBLISHER->value)
    <ul class="menu-inner py-1">
        <li class="menu-item {{ $route == 'publisher.dashboard' ? 'active' : '' }}">
            <a href="{{ route('publisher.dashboard') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>Dashboard</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'publisher.campaigns.index' ? 'active' : '' }}">
            <a href="{{ route('publisher.campaigns.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-grid-alt"></i>
                <div>Campaigns</div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'publisher.pages.index' ? 'active' : '' }}">
            <a href="{{ route('publisher.pages.index') }}" class="menu-link">
                <i class="menu-icon bx bxl-facebook"></i>
                <div>Pages
                    @if ($expiredPages > 0)
                    <span class="badge bg-danger">{{ $expiredPages }}</span>
                    @endif
                </div>
            </a>
        </li>
        <li class="menu-item {{ $route == 'publisher.contents.index' ? 'active' : '' }}">
            <a href="{{ route('publisher.contents.index') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-video"></i>
                <div>Contents</div>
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
        <li class="menu-item {{ $route == 'publisher.tutorials' ? 'active' : '' }}">
            <a href="{{ route('publisher.tutorials') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-book-alt"></i>
                Tutorials
            </a>
        </li>
    </ul>
    @endif

    @if ($user->user_type == \App\Enums\UserType::ADVERTISER->value)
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
                <i class="menu-icon tf-icons bx bx-user-plus"></i>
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
    @endif
</aside>