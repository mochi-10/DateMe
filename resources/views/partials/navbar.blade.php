<nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex justify-content-center">
        <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
            <a class="navbar-brand brand-logo" href="{{ route('admin.profile.dashboard') }}">
                <span class="logo-mini"><h3><b>DateMe</b></h3></span>
            </a>
            <a class="navbar-brand brand-logo-mini" href="{{ route('admin.profile.dashboard') }}">
                <img src="{{ asset('public/images/logo-mini.svg') }}" alt="DateMe"/>
            </a>
            <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                <span class="typcn typcn-th-menu"></span>
            </button>
        </div>
    </div>
    
    <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
        <!-- Search bar -->
        <div class="search-field d-none d-md-block">
            <form class="d-flex align-items-center h-100" action="#">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text"><i class="typcn typcn-zoom"></i></span>
                    </div>
                    <input type="text" class="form-control" placeholder="Search...">
                </div>
            </form>
        </div>
        
        <!-- Right side navigation -->
        <ul class="navbar-nav navbar-nav-right">
            <!-- Notifications -->
            <li class="nav-item dropdown">
                <a class="nav-link count-indicator dropdown-toggle" id="notificationDropdown" href="#" data-toggle="dropdown">
                    <i class="typcn typcn-bell"></i>
                    <span class="count">3</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                    <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
                    <a class="dropdown-item preview-item">
                        <div class="preview-thumbnail">
                            <div class="preview-icon bg-success">
                                <i class="typcn typcn-user"></i>
                            </div>
                        </div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject font-weight-normal">New user registered</h6>
                            <p class="font-weight-light small-text mb-0 text-muted">
                                Just now
                            </p>
                        </div>
                    </a>
                </div>
            </li>
            
            <!-- User Profile -->
            <li class="nav-item nav-profile dropdown">
                <a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" id="profileDropdown">
                    <img src="{{ asset('public/images/faces/face5.jpg') }}" alt="profile" class="rounded-circle" width="40" height="40"/>
                    <span class="nav-profile-name ml-2">{{ Auth::user()->fullname ?? 'Admin' }}</span>
                </a>
                <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="typcn typcn-user text-primary mr-2"></i>
                        Profile
                    </a>
                    <a class="dropdown-item" href="{{ route('admin.settings') }}">
                        <i class="typcn typcn-cog-outline text-primary mr-2"></i>
                        Settings
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="typcn typcn-power-outline text-danger mr-2"></i>
                        Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </li>
        </ul>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
        </button>
    </div>
</nav>
