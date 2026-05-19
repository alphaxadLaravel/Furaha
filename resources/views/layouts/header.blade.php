
<header class="app-topbar psssf-admin">
    <div class="container-fluid topbar-menu">
        <div class="d-flex align-items-center gap-2">
            <!-- PSSSF Brand -->
            <div class="logo-topbar">
                <a href="#" class="logo-light" title="View website">
                    <span class="logo-lg">
                        <img src="/assets/images/logo.png" alt="PSSSF">
                    </span>
                    <span class="logo-sm">
                        <img src="/assets/images/logo-sm.png" alt="PSSSF">
                    </span>
                </a>
                <a href="#" class="logo-dark" title="View website">
                    <span class="logo-lg">
                        <img src="/assets/images/logo-black.png" alt="PSSSF">
                    </span>
                    <span class="logo-sm">
                        <img src="/assets/images/logo-sm.png" alt="PSSSF">
                    </span>
                </a>
            </div>

            <button class="sidenav-toggle-button btn btn-primary btn-icon" aria-label="Toggle menu">
                <i class="ti ti-menu-4 fs-22"></i>
            </button>

            <button class="topnav-toggle-button px-2" data-bs-toggle="collapse" data-bs-target="#topnav-menu-content" aria-label="Menu">
                <i class="ti ti-menu-4 fs-22"></i>
            </button>

            <div class="app-search d-none d-xl-flex">
                <input type="search" class="form-control topbar-search" name="search" placeholder="Search...">
                <i class="ti ti-search app-search-icon text-muted"></i>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2">

            <div class="topbar-item d-none d-sm-flex">
                <button class="topbar-link btn btn-sm" id="light-dark-mode" type="button" aria-label="Toggle light/dark mode" title="Toggle dark mode">
                    <i class="ti ti-moon fs-18 mode-light-icon"></i>
                    <i class="ti ti-sun fs-18 mode-dark-icon d-none"></i>
                </button>
            </div>

            <div class="topbar-item nav-user">
                <div class="dropdown">
                    <a class="topbar-link dropdown-toggle drop-arrow-none px-2" data-bs-toggle="dropdown"
                        data-bs-offset="0,16" href="#!" aria-haspopup="false" aria-expanded="false">
                        <img src="https://media.istockphoto.com/id/588348500/vector/male-avatar-profile-picture-vector.jpg?s=612x612&w=0&k=20&c=tPPah8S9tmcyOXCft1Ct0tCAdpfSaUNhGzJK7kQiQCg="
                            width="32" class="rounded-circle me-lg-2 d-flex" alt="User">
                        <div class="d-lg-flex align-items-center gap-1 d-none text-start">
                            <h5 class="my-0">Admin</h5>
                            <small class="text-muted text-uppercase">Admin</small>
                            <i class="ti ti-chevron-down align-middle"></i>
                        </div>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <div class="dropdown-header noti-title">
                            <h6 class="text-overflow m-0">Welcome back!</h6>
                        </div>
                        <a href="#" class="dropdown-item">
                            <i class="ti ti-user-circle me-2 fs-17 align-middle"></i>
                            <span class="align-middle">Profile</span>
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item text-danger fw-semibold">
                            <i class="ti ti-logout-2 me-2 fs-17 align-middle"></i>
                            <span class="align-middle">Log Out</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
