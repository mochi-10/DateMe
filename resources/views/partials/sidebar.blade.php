<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <!-- Dashboard -->
        <li class="nav-item {{ request()->is('admin/profile/dashboard*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('admin.profile.dashboard') }}">
                <i class="typcn typcn-home-outline menu-icon"></i>
                <span class="menu-title">Dashboard</span>
            </a>
        </li>

        <!-- Users -->
        <li class="nav-item {{ request()->is('admin/users*') ? 'active' : '' }}">
            <a class="nav-link" href="{{ route('users.index') }}">
                <i class="typcn typcn-user-outline menu-icon"></i>
                <span class="menu-title">Users</span>
            </a>
        </li>

        <!-- Matches -->
        <li class="nav-item {{ request()->is('admin/matches*') ? 'active' : '' }}">
            <a class="nav-link" href="#">
                <i class="typcn typcn-heart-outline menu-icon"></i>
                <span class="menu-title">Matches</span>
            </a>
        </li>

        <!-- Messages -->
        <li class="nav-item {{ request()->is('admin/messages*') ? 'active' : '' }}">
            <a class="nav-link" href="#">
                <i class="typcn typcn-messages menu-icon"></i>
                <span class="menu-title">Messages</span>
                <span class="badge badge-danger badge-pill ml-3">New</span>
            </a>
        </li>

        <!-- Reports -->
        <li class="nav-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
            <a class="nav-link" data-toggle="collapse" href="#reports" aria-expanded="false" aria-controls="reports">
                <i class="typcn typcn-chart-bar-outline menu-icon"></i>
                <span class="menu-title">Reports</span>
                <i class="typcn typcn-chevron-down menu-arrow"></i>
            </a>
            <div class="collapse {{ request()->is('admin/reports*') ? 'show' : '' }}" id="reports">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/reports/user-activity') ? 'active' : '' }}" href="#">
                            User Activity
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/reports/registration') ? 'active' : '' }}" href="#">
                            Registration
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <!-- Settings -->
        <li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
            <a class="nav-link" href="#">
                <i class="typcn typcn-cog-outline menu-icon"></i>
                <span class="menu-title">Settings</span>
            </a>
        </li>

        <!-- Help & Support -->
        <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#help" aria-expanded="false" aria-controls="help">
                <i class="typcn typcn-info-large-outline menu-icon"></i>
                <span class="menu-title">Help & Support</span>
                <i class="typcn typcn-chevron-down menu-arrow"></i>
            </a>
            <div class="collapse" id="help">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="#">Documentation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Contact Support</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">FAQs</a>
                    </li>
                </ul>
            </div>
        </li>
    </ul>
</nav>
