
<div class="sidenav-menu psssf-admin">
    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="logo">
        <span class="logo logo-light">
            <span class="logo-lg"><img src="{{ asset('assets/images/main.png') }}" style="height: 40px; width: auto;" alt="logo"></span>
            <span class="logo-sm"><img src="{{ asset('assets/images/fav.png') }}" style="height: 40px; width: auto;" alt="small logo"></span>
        </span>
        <span class="logo logo-dark">
            <span class="logo-lg"><img src="{{ asset('assets/images/main.png') }}" style="height: 40px; width: auto;" alt="dark logo"></span>
            <span class="logo-sm"><img src="{{ asset('assets/images/fav.png') }}" style="height: 40px; width: auto;" alt="small logo"></span>
        </span>
    </a>

    <!-- Sidebar Hover Menu Toggle Button -->
    <button class="button-on-hover">
        <i class="ti ti-menu-4 fs-22 align-middle"></i>
    </button>

    <!-- Full Sidebar Menu Close Button -->
    <button class="button-close-offcanvas">
        <i class="ti ti-x align-middle"></i>
    </button>

    <div class="scrollbar" data-simplebar>
        <ul class="side-nav">
            <li class="side-nav-title">Main</li>
            <li class="side-nav-item">
                <a href="{{ route('dashboard') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-layout-dashboard"></i></span>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('members.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-users-group"></i></span>
                    <span class="menu-text">Members</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('contributions.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-building-bank"></i></span>
                    <span class="menu-text">Contributions</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a data-bs-toggle="collapse" href="#sidebarFHEvents" aria-expanded="false" aria-controls="sidebarFHEvents" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-calendar-event"></i></span>
                    <span class="menu-text">F & H Events</span>
                    <span class="menu-arrow"></span>
                </a>
                <div class="collapse" id="sidebarFHEvents">
                    <ul class="sub-menu">
                        <li class="side-nav-item"><a href="{{ route('furaha-events.index') }}" class="side-nav-link"><span class="menu-text">Furaha Events</span></a></li>
                        <li class="side-nav-item"><a href="{{ route('uzuni-events.index') }}" class="side-nav-link"><span class="menu-text">Uzuni Events</span></a></li>
                    </ul>
                </div>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('payments.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-wallet"></i></span>
                    <span class="menu-text">Payments</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('reports.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-chart-bar"></i></span>
                    <span class="menu-text">Reports</span>
                </a>
            </li>

            <li class="side-nav-title mt-2">Administration</li>
            <li class="side-nav-item">
                <a href="{{ route('users.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-users"></i></span>
                    <span class="menu-text">User & Roles</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('settings.categories') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-settings"></i></span>
                    <span class="menu-text">Settings</span>
                </a>
            </li>
            <li class="side-nav-item">
                <a href="{{ route('activity-logs.index') }}" class="side-nav-link">
                    <span class="menu-icon"><i class="ti ti-history"></i></span>
                    <span class="menu-text">Activity Logs</span>
                </a>
            </li>
        </ul>
    </div>
</div>
