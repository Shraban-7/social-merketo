<nav class="navbar navbar-light bg-navbar-theme border-top">
    <div class="container-fluid">
        <ul class="navbar-nav d-flex flex-row justify-content-around w-100">
            <li class="nav-item">
                <a class="nav-link active text-center" href="{{ route('advertiser.dashboard') }}">
                    <i class="bx bx-home fs-3 text-primary"></i><br>Home
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-center" href="{{ route('advertiser.campaigns.index') }}">
                    <i class="bx bx-broadcast fs-3 text-primary"></i><br>Campaigns
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-center" href="{{ route('advertiser.campaigns.create') }}">
                    <i class="bx bxs-file-plus fs-3 text-primary"></i><br>Create
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-center" href="{{ route('advertiser.profile.index') }}">
                    <i class="bx bx-user fs-3 text-primary"></i><br>Profile
                </a>
            </li>
        </ul>
    </div>
</nav>
