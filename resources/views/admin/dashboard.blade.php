@extends('layouts.backend')

@section('content')
<div class="container-scroller">
  @csrf

  <!-- Navbar -->
  <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
    <div class="navbar-brand-wrapper d-flex justify-content-center">
      <div class="navbar-brand-inner-wrapper d-flex justify-content-between align-items-center w-100">
        <a href="../../index2.html" class="logo">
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
      <!-- User Profile -->
      <ul class="navbar-nav mr-lg-2">
        <li class="nav-item nav-profile dropdown">
          <a class="nav-link" href="#" data-toggle="dropdown" id="profileDropdown">
            <img src="{{ asset('public/images/faces/face5.jpg') }}" alt="profile" class="rounded-circle" width="40" height="40"/>
            <span class="nav-profile-name ml-2">{{ Auth::user()->name ?? 'Admin' }}</span>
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

      <!-- Notifications -->
      <ul class="navbar-nav navbar-nav-right">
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
                <p class="font-weight-light small-text text-muted mb-0">
                  Just now
                </p>
              </div>
            </a>
            <a class="dropdown-item preview-item">
              <div class="preview-thumbnail">
                <div class="preview-icon bg-warning">
                  <i class="typcn typcn-heart"></i>
                </div>
              </div>
              <div class="preview-item-content">
                <h6 class="preview-subject font-weight-normal">New match</h6>
                <p class="font-weight-light small-text text-muted mb-0">
                  1 hour ago
                </p>
              </div>
            </a>
          </div>
        </li>
        <li class="nav-item nav-settings d-none d-lg-flex">
          <a class="nav-link" href="#">
            <i class="typcn typcn-cog-outline"></i>
          </a>
        </li>
      </ul>

      <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
        <span class="typcn typcn-th-menu"></span>
      </button>
    </div>
  </nav>

  <!-- Page Wrapper -->
  <div class="container-fluid page-body-wrapper">
    <!-- Sidebar -->
    <nav class="sidebar sidebar-offcanvas" id="sidebar">
      <ul class="nav">
        <li class="nav-item {{ request()->is('admin/profile/dashboard*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('admin.profile.dashboard') }}">
            <i class="typcn typcn-home-outline menu-icon"></i>
            <span class="menu-title">Dashboard</span>
          </a>
        </li>

        <!-- Users Section -->
        <li class="nav-item {{ request()->is('users*') ? 'active' : '' }}">
          <a class="nav-link" data-toggle="collapse" href="#users" aria-expanded="false" aria-controls="users">
            <i class="typcn typcn-user menu-icon"></i>
            <span class="menu-title">Users</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse {{ request()->is('users*') ? 'show' : '' }}" id="users">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.index') ? 'active' : '' }}" href="{{ route('users.index') }}">
                  All Users
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.create') ? 'active' : '' }}" href="{{ route('users.create') }}">
                  Add New User
                </a>
              </li>
            </ul>
          </div>
        </li>

        <!-- Matches Section -->
        <li class="nav-item {{ request()->is('matches*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('matches.index') }}">
            <i class="typcn typcn-heart-outline menu-icon"></i>
            <span class="menu-title">Matches</span>
          </a>
        </li>

        <!-- Messages Section -->
        <li class="nav-item {{ request()->is('messages*') ? 'active' : '' }}">
          <a class="nav-link" href="{{ route('messages') }}">
            <i class="typcn typcn-messages menu-icon"></i>
            <span class="menu-title">Messages</span>
            <span class="badge badge-danger ml-auto">3</span>
          </a>
        </li>

        <!-- Reports Section -->
        <li class="nav-item {{ request()->is('admin/reports*') ? 'active' : '' }}">
          <a class="nav-link" data-toggle="collapse" href="#reports" aria-expanded="false" aria-controls="reports">
            <i class="typcn typcn-warning-outline menu-icon"></i>
            <span class="menu-title">Reports</span>
            <i class="menu-arrow"></i>
            <span class="badge badge-danger ml-auto">5</span>
          </a>
          <div class="collapse {{ request()->is('admin/reports*') ? 'show' : '' }}" id="reports">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item">
                <a class="nav-link" href="#">User Reports</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Content Reports</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Spam Reports</a>
              </li>
            </ul>
          </div>
        </li>

        <!-- Settings Section -->
        <li class="nav-item {{ request()->is('admin/settings*') ? 'active' : '' }}">
          <a class="nav-link" data-toggle="collapse" href="#settings" aria-expanded="false" aria-controls="settings">
            <i class="typcn typcn-cog-outline menu-icon"></i>
            <span class="menu-title">Settings</span>
            <i class="menu-arrow"></i>
          </a>
          <div class="collapse {{ request()->is('admin/settings*') ? 'show' : '' }}" id="settings">
            <ul class="nav flex-column sub-menu">
              <li class="nav-item">
                <a class="nav-link" href="#">General Settings</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Matching Settings</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Email Templates</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="#">Payment Settings</a>
              </li>
            </ul>
          </div>
        </li>
            <div class="collapse" id="ui-basic">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/buttons.html">Buttons</a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/dropdowns.html">Dropdowns</a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/ui-features/typography.html">Typography</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
              <i class="typcn typcn-film menu-icon"></i>
              <span class="menu-title">Form elements</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="form-elements">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="pages/forms/basic_elements.html">Basic Elements</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#charts" aria-expanded="false" aria-controls="charts">
              <i class="typcn typcn-chart-pie-outline menu-icon"></i>
              <span class="menu-title">Charts</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="charts">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/charts/chartjs.html">ChartJs</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
              <i class="typcn typcn-th-small-outline menu-icon"></i>
              <span class="menu-title">Tables</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="tables">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/tables/basic-table.html">Basic table</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#icons" aria-expanded="false" aria-controls="icons">
              <i class="typcn typcn-compass menu-icon"></i>
              <span class="menu-title">Icons</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="icons">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/icons/mdi.html">Mdi icons</a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
              <i class="typcn typcn-user-add-outline menu-icon"></i>
              <span class="menu-title">User Pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="auth">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/samples/login.html"> Login </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/register.html"> Register </a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#error" aria-expanded="false" aria-controls="error">
              <i class="typcn typcn-globe-outline menu-icon"></i>
              <span class="menu-title">Error pages</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="error">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"> <a class="nav-link" href="pages/samples/error-404.html"> 404 </a></li>
                <li class="nav-item"> <a class="nav-link" href="pages/samples/error-500.html"> 500 </a></li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="https://bootstrapdash.com/demo/polluxui-free/docs/documentation.html">
              <i class="typcn typcn-mortar-board menu-icon"></i>
              <span class="menu-title">Documentation</span>
            </a>
          </li>
        </ul>
      </nav>
      <!-- partial -->
      <div class="main-panel">
        <div class="content-wrapper">
          <!-- Page Header -->
          <div class="page-header mb-4">
            <h3 class="page-title">
              <span class="page-title-icon bg-gradient-primary text-white mr-2">
                <i class="typcn typcn-chart-line-outline"></i>
              </span>
              Dashboard Overview
            </h3>
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
              </ol>
            </nav>
          </div>

          <!-- Stats Cards -->
          <div class="row">
            <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="text-muted font-weight-normal mb-2">Total Users</h6>
                      <h2 class="mb-0">{{ number_format($stats['total_users']) }}</h2>
                      <div class="d-flex align-items-center mt-2">
                        <span class="text-success font-weight-bold">+{{ $stats['new_users_this_month'] }} this month</span>
                        <small class="text-muted ml-1">vs last month</small>
                      </div>
                    </div>
                    <div class="icon-box bg-primary">
                      <i class="typcn typcn-user"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="text-muted font-weight-normal mb-2">Active Users</h6>
                      <h2 class="mb-0">{{ number_format($stats['active_users']) }}</h2>
                      <div class="d-flex align-items-center mt-2">
                        <span class="text-success font-weight-bold">Last 30 days</span>
                        <small class="text-muted ml-1">vs last month</small>
                      </div>
                    </div>
                    <div class="icon-box bg-success">
                      <i class="typcn typcn-group-outline"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="text-muted font-weight-normal mb-2">Total Posts</h6>
                      <h2 class="mb-0">{{ number_format($stats['total_posts']) }}</h2>
                      <div class="d-flex align-items-center mt-2">
                        <span class="text-success font-weight-bold"></span>
                        <small class="text-muted ml-1">vs last month</small>
                      </div>
                    </div>
                    <div class="icon-box bg-warning">
                      <i class="typcn typcn-document-text"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="text-muted font-weight-normal mb-2">Activity</h6>
                      <h2 class="mb-0">{{ $stats['user_activity']['today'] }} today</h2>
                      <div class="d-flex align-items-center mt-2">
                        <span class="text-success font-weight-bold">{{ $stats['user_activity']['this_week'] }} this week</span>
                        <small class="text-muted ml-1">vs last month</small>
                      </div>
                    </div>
                    <div class="icon-box bg-info">
                      <i class="typcn typcn-chart-line-outline"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Key Metrics Row -->
          <div class="row mb-4">
            <!-- Total Users -->
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="card-title mb-1">Total Users</h6>
                      <h2 class="mb-0">{{ number_format($stats['total_users'] ?? 0) }}</h2>
                    </div>
                    <div class="icon-box">
                      <i class="typcn typcn-group"></i>
                    </div>
                  </div>
                  <div class="mt-3">
                    <div class="d-flex justify-content-between">
                      <span class="small">This Month</span>
                      <span class="small">{{ $stats['new_users_this_month'] ?? 0 }} New</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Total Matches -->
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card bg-gradient-success text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="card-title mb-1">Total Matches</h6>
                      <h2 class="mb-0">{{ number_format($stats['total_matches'] ?? 0) }}</h2>
                    </div>
                    <div class="icon-box">
                      <i class="typcn typcn-heart"></i>
                    </div>
                  </div>
                  <div class="mt-3">
                    <div class="d-flex justify-content-between">
                      <span class="small">This Week</span>
                      <span class="small">{{ $stats['new_matches_this_week'] ?? 0 }} New</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Active Conversations -->
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card bg-gradient-info text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="card-title mb-1">Messages</h6>
                      <h2 class="mb-0">{{ number_format($stats['total_messages'] ?? 0) }}</h2>
                    </div>
                    <div class="icon-box">
                      <i class="typcn typcn-messages"></i>
                    </div>
                  </div>
                  <div class="mt-3">
                    <div class="d-flex justify-content-between">
                      <span class="small">Today</span>
                      <span class="small">{{ $stats['messages_today'] ?? 0 }} New</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Revenue -->
            <div class="col-md-3 grid-margin stretch-card">
              <div class="card bg-gradient-danger text-white">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center">
                    <div>
                      <h6 class="card-title mb-1">Revenue</h6>
                      <h2 class="mb-0">${{ number_format($stats['revenue'] ?? 0, 2) }}</h2>
                    </div>
                    <div class="icon-box">
                      <i class="typcn typcn-credit-card"></i>
                    </div>
                  </div>
                  <div class="mt-3">
                    <div class="d-flex justify-content-between">
                      <span class="small">This Month</span>
                      <span class="small">${{ number_format($stats['monthly_revenue'] ?? 0, 2) }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Middle Row: User Activity & Growth -->
          <div class="row mb-4">
            <!-- User Growth Chart -->
            <div class="col-md-8 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">User Growth</h4>
                    <div class="dropdown">
                      <button class="btn btn-sm btn-link p-0" type="button" id="growthDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="typcn typcn-chevron-down"></i>
                      </button>
                      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="growthDropdown">
                        <a class="dropdown-item" href="#">Last 7 days</a>
                        <a class="dropdown-item" href="#">Last 30 days</a>
                        <a class="dropdown-item" href="#">This Year</a>
                      </div>
                    </div>
                  </div>
                  <canvas id="userGrowthChart"></canvas>
                </div>
              </div>
            </div>

            <!-- User Activity Overview -->
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title mb-3">User Activity</h4>
                  <div class="activity-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="d-flex align-items-center">
                        <div class="icon-box bg-primary">
                          <i class="typcn typcn-user"></i>
                        </div>
                        <div class="ml-3">
                          <h6 class="mb-0">New Users</h6>
                          <small class="text-muted">This Week</small>
                        </div>
                      </div>
                      <span class="badge badge-primary">{{ $stats['new_users_this_week'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <div class="d-flex align-items-center">
                        <div class="icon-box bg-success">
                          <i class="typcn typcn-heart"></i>
                        </div>
                        <div class="ml-3">
                          <h6 class="mb-0">New Matches</h6>
                          <small class="text-muted">This Week</small>
                        </div>
                      </div>
                      <span class="badge badge-success">{{ $stats['new_matches_this_week'] ?? 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="d-flex align-items-center">
                        <div class="icon-box bg-info">
                          <i class="typcn typcn-messages"></i>
                        </div>
                        <div class="ml-3">
                          <h6 class="mb-0">New Messages</h6>
                          <small class="text-muted">Today</small>
                        </div>
                      </div>
                      <span class="badge badge-info">{{ $stats['messages_today'] ?? 0 }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Bottom Row: Recent Activities & Statistics -->
          <div class="row">
            <!-- Recent Users -->
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title mb-0">Recent Users</h4>
                    <a href="{{ route('users.index') }}" class="btn btn-sm btn-link">View All</a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Joined</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($recentUsers as $user)
                        <tr>
                          <td>
                            <div class="d-flex align-items-center">
                              <img src="{{ $user->profile_photo_url }}" class="rounded-circle" width="30" height="30" alt="profile">
                              <span class="ml-2">{{ $user->name }}</span>
                            </div>
                          </td>
                          <td>{{ $user->email }}</td>
                          <td>{{ $user->created_at->diffForHumans() }}</td>
                          <td>
                            <span class="badge {{ $user->email_verified_at ? 'badge-success' : 'badge-warning' }}">
                              {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                            </span>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="4" class="text-center">No users found</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>

            <!-- User Demographics -->
            <div class="col-md-6 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title mb-3">User Demographics</h4>
                  <div class="row">
                    <div class="col-md-6">
                      <h6>Gender Distribution</h6>
                      <canvas id="genderChart" height="200"></canvas>
                    </div>
                    <div class="col-md-6">
                      <h6>Age Groups</h6>
                      <canvas id="ageChart" height="200"></canvas>
                    </div>
                  </div>
                  <div class="mt-4">
                    <h6>Top Locations</h6>
                    <div class="table-responsive">
                      <table class="table table-sm">
                        <thead>
                          <tr>
                            <th>Location</th>
                            <th>Users</th>
                            <th>% of Total</th>
                          </tr>
                        </thead>
                        <tbody>
                          @foreach($topLocations as $location)
                          <tr>
                            <td>{{ $location->city }}, {{ $location->country }}</td>
                            <td>{{ $location->total }}</td>
                            <td>{{ number_format(($location->total / $stats['total_users']) * 100, 1) }}%</td>
                          </tr>
                          @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Additional Stats Row -->
          <div class="row">
            <div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title mb-4">User Activity Overview</h4>
                  <div class="table-responsive">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Period</th>
                          <th>Active Users</th>
                          <th>New Signups</th>
                          <th>Growth</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Today</td>
                          <td>{{ $stats['user_activity']['today'] ?? 0 }}</td>
                          <td>{{ $stats['new_users_today'] ?? 0 }}</td>
                          <td>
                            @php
                              $yesterday = $stats['user_activity']['yesterday'] ?? 0;
                              $growth = $yesterday > 0 ? (($stats['user_activity']['today'] - $yesterday) / $yesterday * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>This Week</td>
                          <td>{{ $stats['user_activity']['this_week'] ?? 0 }}</td>
                          <td>{{ $stats['new_users_this_week'] ?? 0 }}</td>
                          <td>
                            @php
                              $lastWeek = $stats['user_activity']['last_week'] ?? 0;
                              $growth = $lastWeek > 0 ? (($stats['user_activity']['this_week'] - $lastWeek) / $lastWeek * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>This Month</td>
                          <td>{{ $stats['user_activity']['this_month'] ?? 0 }}</td>
                          <td>{{ $stats['new_users_this_month'] ?? 0 }}</td>
                          <td>
                            @php
                              $lastMonth = $stats['user_activity']['last_month'] ?? 0;
                              $growth = $lastMonth > 0 ? (($stats['user_activity']['this_month'] - $lastMonth) / $lastMonth * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
                    <h4 class="card-title mb-0">User Management</h4>
                    <a href="{{ route('users.index') }}" class="btn btn-gradient-primary btn-sm">
                      <i class="typcn typcn-plus"></i> Add New User
                    </a>
                  </div>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Profile</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Phone</th>
                          <th>Status</th>
                          <th>Role</th>
                          <th>Joined</th>
                          <th>Actions</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($users as $user)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td class="py-2">
                            <img src="{{ asset('public/images/faces/face1.jpg') }}" class="img-sm rounded-circle" alt="profile">
                          </td>
                          <td>{{ $user->fullname ?? 'N/A' }}</td>
                          <td>{{ $user->email }}</td>
                          <td>{{ $user->phone ?? 'N/A' }}</td>
                          <td>
                            @if($user->status === 'active')
                              <label class="badge badge-success">Active</label>
                            @elseif($user->status === 'inactive')
                              <label class="badge badge-danger">Inactive</label>
                            @else
                              <label class="badge badge-warning">Pending</label>
                            @endif
                          </td>
                          <td>
                            <label class="badge {{ $user->role === 'admin' ? 'badge-info' : 'badge-primary' }}">
                              {{ ucfirst($user->role ?? 'user') }}
                            </label>
                          </td>
                          <td>{{ $user->created_at->format('M d, Y') }}</td>
                          <td>
                            <div class="btn-group" role="group">
                              <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-primary btn-sm" title="Edit">
                                <i class="typcn typcn-edit"></i>
                              </a>
                              <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm" title="Delete"
                                  onclick="return confirm('Are you sure you want to delete this user?')">
                                  <i class="typcn typcn-trash"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="9" class="text-center py-4">
                            <div class="text-muted">No users found. <a href="{{ route('users.create') }}">Add a new user</a> to get started.</div>
                          </td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                  @if($users->hasPages())
                    <div class="mt-4">
                      {{ $users->links() }}
                    </div>
                  @endif
                </div>
              </div>
            </div>
          </div>


                  <!-- <div class="text-center">
                    <a href="{{ route('users.create') }}" class="btn btn-gradient-primary btn-sm">
                      <i class="typcn typcn-plus"></i> Add New User
                    </a>
                  </div> -->
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">User Activity Overview</h4>
                  <div class="table-responsive">
                    <table class="table table-striped">
                      <thead>
                        <tr>
                          <th>Period</th>
                          <th>Active Users</th>
                          <th>New Users</th>
                          <th>Growth</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr>
                          <td>Today</td>
                          <td>{{ $stats['user_activity']['today'] }}</td>
                          <td>{{ $stats['new_users_today'] ?? 0 }}</td>
                          <td>
                            @php
                              $yesterday = $stats['user_activity']['yesterday'] ?? 0;
                              $growth = $yesterday > 0 ? (($stats['user_activity']['today'] - $yesterday) / $yesterday * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>This Week</td>
                          <td>{{ $stats['user_activity']['this_week'] }}</td>
                          <td>{{ $stats['new_users_this_week'] ?? 0 }}</td>
                          <td>
                            @php
                              $lastWeek = $stats['user_activity']['last_week'] ?? 0;
                              $growth = $lastWeek > 0 ? (($stats['user_activity']['this_week'] - $lastWeek) / $lastWeek * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                        <tr>
                          <td>This Month</td>
                          <td>{{ $stats['user_activity']['this_month'] }}</td>
                          <td>{{ $stats['new_users_this_month'] }}</td>
                          <td>
                            @php
                              $lastMonth = $stats['user_activity']['last_month'] ?? 0;
                              $growth = $lastMonth > 0 ? (($stats['user_activity']['this_month'] - $lastMonth) / $lastMonth * 100) : 100;
                            @endphp
                            <div class="d-flex align-items-center">
                              <i class="typcn {{ $growth >= 0 ? 'typcn-arrow-up-thick text-success' : 'typcn-arrow-down-thick text-danger' }}"></i>
                              <span class="ml-1">{{ number_format(abs($growth), 1) }}%</span>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Recent Activity</h4>
                    <a href="#" class="btn btn-sm btn-link">View All</a>
                  </div>
                  <div class="activity-feed">
                    @forelse($recentActivities as $activity)
                    <div class="d-flex align-items-start pb-3 {{ !$loop->last ? 'border-bottom mb-3' : '' }}">
                      <div class="activity-avatar">
                        <img src="{{ $activity['user_avatar'] ?? asset('public/images/faces/face1.jpg') }}" class="rounded-circle" alt="{{ $activity['user_name'] }}" width="40" height="40">
                        <span class="activity-badge bg-{{ $activity['type_color'] ?? 'primary' }}">
                          <i class="typcn typcn-{{ $activity['icon'] ?? 'info' }}"></i>
                        </span>
                      </div>
                      <div class="ml-3">
                        <h6 class="mb-1">{{ $activity['title'] }}</h6>
                        <p class="text-muted mb-0">{{ $activity['description'] }}</p>
                        <small class="text-muted">{{ $activity['time_ago'] }}</small>
                      </div>
                    </div>
                    @empty
                    <div class="text-center py-4">
                      <i class="typcn typcn-info-large text-muted" style="font-size: 2rem;"></i>
                      <p class="mt-2 text-muted">No recent activities</p>
                    </div>
                    @endforelse
                  </div>
                </div>
              </div>
            </div>
          </div>


            <div class="col-12 grid-margin">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">User Growth</h4>
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="dropdown">
                      <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="userGrowthDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        This Month
                      </button>
                      <div class="dropdown-menu" aria-labelledby="userGrowthDropdown">
                        <a class="dropdown-item" href="#" data-period="week">This Week</a>
                        <a class="dropdown-item active" href="#" data-period="month">This Month</a>
                        <a class="dropdown-item" href="#" data-period="year">This Year</a>
                      </div>
                    </div>
                  </div>
                  <div class="chart-container">
                    <canvas id="userGrowthChart" height="250"></canvas>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>

          <div class="row">
            <div class="col-md-12 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Recent Users</h4>
                  <div class="table-responsive">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <th>#</th>
                          <th>Name</th>
                          <th>Email</th>
                          <th>Joined At</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        @forelse($stats['recent_users'] as $user)
                        <tr>
                          <td>{{ $loop->iteration }}</td>
                          <td>{{ $user->name }}</td>
                          <td>{{ $user->email }}</td>
                          <td>{{ $user->created_at->format('M d, Y') }}</td>
                          <td>
                            @if($user->is_active)
                              <label class="badge badge-success">Active</label>
                            @else
                              <label class="badge badge-danger">Inactive</label>
                            @endif
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="5" class="text-center">No users found.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-xl-6 grid-margin stretch-card flex-column">
                <h5 class="mb-2 text-titlecase mb-4">Status statistics</h5>
              <div class="row">
                <div class="col-md-6 grid-margin stretch-card">
                  <div class="card">
                    <div class="card-body d-flex flex-column justify-content-between">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <p class="mb-0 text-muted">Transactions</p>
                        <p class="mb-0 text-muted">+1.37%</p>
                      </div>
                      <h4>1352</h4>
                      <canvas id="transactions-chart" class="mt-auto" height="65"></canvas>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 grid-margin stretch-card">
                  <div class="card">
                    <div class="card-body d-flex flex-column justify-content-between">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                          <p class="mb-2 text-muted">Sales</p>
                          <h6 class="mb-0">563</h6>
                        </div>
                        <div>
                          <p class="mb-2 text-muted">Orders</p>
                          <h6 class="mb-0">720</h6>
                        </div>
                        <div>
                          <p class="mb-2 text-muted">Active Users</p>
                          <h6 class="mb-0">{{ $stats['active_users'] }}</h6>
                        </div>
                      </div>
                      <canvas id="sales-chart-a" class="mt-auto" height="65"></canvas>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row h-100">
                <div class="col-md-6 stretch-card grid-margin grid-margin-md-0">
                  <div class="card">
                    <div class="card-body d-flex flex-column justify-content-between">
                      <p class="text-muted">Sales Analytics</p>
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="mb-">27632</h3>
                        <h3 class="mb-">78%</h3>
                      </div>
                      <canvas id="sales-chart-b" class="mt-auto" height="38"></canvas>
                    </div>
                  </div>
                </div>
                <div class="col-md-6 stretch-card">
                  <div class="card">
                    <div class="card-body">
                      <div class="row h-100">
                        <div class="col-md-4">
                          <figure class="avatar mx-auto mb-4 mb-md-0">
                            <img src="images/faces/face20.jpg" alt="avatar">
                          </figure>
                        </div>
                        <div class="col-md-8">
                          <h5 class="text-white text-center text-md-left">Phoebe Kennedy</h5>
                          <p class="text-white text-center text-md-left">kennedy@gmail.com</p>
                          <div class="d-flex align-items-center justify-content-between info pt-2">
                            <div>
                              <p class="text-white font-weight-bold">Birth date</p>
                              <p class="text-white font-weight-bold">Birth city</p>
                            </div>
                            <div>
                              <p class="text-white">16 Sep 2019</p>
                              <p class="text-white">Netherlands</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-xl-6 grid-margin stretch-card flex-column">
              <h5 class="mb-2 text-titlecase mb-4">Income statistics</h5>
              <div class="row h-100">
                <div class="col-md-12 stretch-card">
                  <div class="card">
                    <div class="card-body">
                      <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                          <p class="mb-3">Monthly Increase</p>
                          <h3>67842</h3>
                        </div>
                        <div id="income-chart-legend" class="d-flex flex-wrap mt-1 mt-md-0"></div>
                      </div>
                      <canvas id="income-chart"></canvas>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-xl-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body border-bottom">
                  <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-2 mb-md-0 text-uppercase font-weight-medium">Overall sales</h6>
                    <div class="dropdown">
                      <button class="btn bg-white p-0 pb-1 text-muted btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Last 30 days
                      </button>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                        <h6 class="dropdown-header">Settings</h6>
                        <a class="dropdown-item" href="javascript:;">Action</a>
                        <a class="dropdown-item" href="javascript:;">Another action</a>
                        <a class="dropdown-item" href="javascript:;">Something else here</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:;">Separated link</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <canvas id="sales-chart-c" class="mt-2"></canvas>
                  <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-3 mt-4">
                    <div class="d-flex flex-column justify-content-center align-items-center">
                      <p class="text-muted">Gross Sales</p>
                      <h5>492</h5>
                      <div class="d-flex align-items-baseline">
                        <p class="text-success mb-0">0.5%</p>
                        <i class="typcn typcn-arrow-up-thick text-success"></i>
                      </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                      <p class="text-muted">Purchases</p>
                      <h5>87k</h5>
                      <div class="d-flex align-items-baseline">
                        <p class="text-success mb-0">0.8%</p>
                        <i class="typcn typcn-arrow-up-thick text-success"></i>
                      </div>
                    </div>
                    <div class="d-flex flex-column justify-content-center align-items-center">
                      <p class="text-muted">Tax Return</p>
                      <h5>882</h5>
                      <div class="d-flex align-items-baseline">
                        <p class="text-danger mb-0">-04%</p>
                        <i class="typcn typcn-arrow-down-thick text-danger"></i>
                      </div>
                    </div>
                  </div>
                  <div class="d-flex justify-content-between align-items-center">
                    <div class="dropdown">
                      <button class="btn bg-white p-0 pb-1 pt-1 text-muted btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Last 7 days
                      </button>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton3">
                        <h6 class="dropdown-header">Settings</h6>
                        <a class="dropdown-item" href="javascript:;">Action</a>
                        <a class="dropdown-item" href="javascript:;">Another action</a>
                        <a class="dropdown-item" href="javascript:;">Something else here</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:;">Separated link</a>
                      </div>
                    </div>
                    <p class="mb-0">overview</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 grid-margin stretch-card">
              <div class="row">
                <div class="col-md-12 grid-margin stretch-card">
                  <div class="card newsletter-card bg-gradient-warning">
                    <div class="card-body">
                      <div class="d-flex flex-column align-items-center justify-content-center h-100">
                        <h5 class="mb-3 text-white">Newsletter</h5>
                        <form class="form d-flex flex-column align-items-center justify-content-between w-100">
                          <div class="form-group mb-2 w-100">
                            <input type="text" class="form-control" placeholder="email address">
                          </div>
                          <button class="btn btn-danger btn-rounded mt-1" type="submit">Subscribe</button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-md-12 stretch-card">
                  <div class="card profile-card bg-gradient-primary">
                    <div class="card-body">
                      <div class="row align-items-center h-100">
                        <div class="col-md-4">
                          <figure class="avatar mx-auto mb-4 mb-md-0">
                            <img src="images/faces/face20.jpg" alt="avatar">
                          </figure>
                        </div>
                        <div class="col-md-8">
                          <h5 class="text-white text-center text-md-left">Phoebe Kennedy</h5>
                          <p class="text-white text-center text-md-left">kennedy@gmail.com</p>
                          <div class="d-flex align-items-center justify-content-between info pt-2">
                            <div>
                              <p class="text-white font-weight-bold">Birth date</p>
                              <p class="text-white font-weight-bold">Birth city</p>
                            </div>
                            <div>
                              <p class="text-white">16 Sep 2019</p>
                              <p class="text-white">Netherlands</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6 col-xl-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body border-bottom">
                  <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h6 class="mb-2 mb-md-0 text-uppercase font-weight-medium">Sales statistics</h6>
                    <div class="dropdown">
                      <button class="btn bg-white p-0 pb-1 text-muted btn-sm dropdown-toggle" type="button" id="dropdownMenuSizeButton4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          Last 7 days
                      </button>
                      <div class="dropdown-menu" aria-labelledby="dropdownMenuSizeButton4">
                        <h6 class="dropdown-header">Settings</h6>
                        <a class="dropdown-item" href="javascript:;">Action</a>
                        <a class="dropdown-item" href="javascript:;">Another action</a>
                        <a class="dropdown-item" href="javascript:;">Something else here</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="javascript:;">Separated link</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card-body">
                  <canvas id="sales-chart-d" height="320"></canvas>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Expenses</p>
                      <h1 class="mb-0">8742</h1>
                    </div>
                    <i class="typcn typcn-briefcase icon-xl text-secondary"></i>
                  </div>
                  <canvas id="expense-chart" height="80"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Budget</p>
                      <h1 class="mb-0">47,840</h1>
                    </div>
                    <i class="typcn typcn-chart-pie icon-xl text-secondary"></i>
                  </div>
                  <canvas id="budget-chart" height="80"></canvas>
                </div>
              </div>
            </div>
            <div class="col-md-4 grid-margin stretch-card">
              <div class="card">
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between justify-content-md-center justify-content-xl-between flex-wrap mb-4">
                    <div>
                      <p class="mb-2 text-md-center text-lg-left">Total Balance</p>
                      <h1 class="mb-0">$7,243</h1>
                    </div>
                    <i class="typcn typcn-clipboard icon-xl text-secondary"></i>
                  </div>
                  <canvas id="balance-chart" height="80"></canvas>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="card">
                <div class="table-responsive pt-3">
                  <table class="table table-striped project-orders-table">
                    <thead>
                      <tr>
                        <th class="ml-5">ID</th>
                        <th>Project name</th>
                        <th>Customer</th>
                        <th>Deadline</th>
                        <th>Payouts	</th>
                        <th>Traffic</th>
                        <th>Actions</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>#D1</td>
                        <td>Consectetur adipisicing elit </td>
                        <td>Beulah Cummings</td>
                        <td>03 Jan 2019</td>
                        <td>$ 5235</td>
                        <td>1.3K</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>#D2</td>
                        <td>Correlation natural resources silo</td>
                        <td>Mitchel Dunford</td>
                        <td>09 Oct 2019</td>
                        <td>$ 3233</td>
                        <td>5.4K</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>#D3</td>
                        <td>social capital compassion social</td>
                        <td>Pei Canaday</td>
                        <td>18 Jun 2019</td>
                        <td>$ 4311</td>
                        <td>2.1K</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>#D4</td>
                        <td>empower communities thought</td>
                        <td>Gaynell Sharpton</td>
                        <td>23 Mar 2019</td>
                        <td>$ 7743</td>
                        <td>2.7K</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                      <tr>
                        <td>#D5</td>
                        <td> Targeted effective; mobilize </td>
                        <td>Audrie Midyett</td>
                        <td>22 Aug 2019</td>
                        <td>$ 2455</td>
                        <td>1.2K</td>
                        <td>
                          <div class="d-flex align-items-center">
                            <button type="button" class="btn btn-success btn-sm btn-icon-text mr-3">
                              Edit
                              <i class="typcn typcn-edit btn-icon-append"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-sm btn-icon-text">
                              Delete
                              <i class="typcn typcn-delete-outline btn-icon-append"></i>
                            </button>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

        </div>
        <!-- content-wrapper ends -->
        <!-- partial:partials/_footer.html -->
        <footer class="footer">
            <div class="card">
                <div class="card-body">
                    <div class="d-sm-flex justify-content-center justify-content-sm-between">
                        <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">Copyright © 2020 <a href="https://www.bootstrapdash.com/" class="text-muted" target="_blank">Bootstrapdash</a>. All rights reserved.</span>
                        <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center text-muted">Free <a href="https://www.bootstrapdash.com/" class="text-muted" target="_blank">Bootstrap dashboard</a> templates from Bootstrapdash.com</span>
                    </div>
                </div>
            </div>
        </footer>
        <!-- partial -->
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>

  <style>
    /* Custom Dashboard Styles */
    .card {
      border: none;
      border-radius: 10px;
      box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      margin-bottom: 1.5rem;
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }

    .card-title {
      font-weight: 600;
      color: #2c2e3e;
      margin-bottom: 1.5rem;
    }

    .icon-box {
      width: 48px;
      height: 48px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.5rem;
      color: white;
    }

    .bg-primary { background-color: #667eea !important; }
    .bg-success { background-color: #48bb78 !important; }
    .bg-warning { background-color: #ed8936 !important; }
    .bg-danger { background-color: #f56565 !important; }
    .bg-info { background-color: #4299e1 !important; }

    .activity-avatar {
      position: relative;
      width: 40px;
      height: 40px;
      flex-shrink: 0;
    }

    .activity-badge {
      position: absolute;
      bottom: -5px;
      right: -5px;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 10px;
      border: 2px solid #fff;
    }

    .chart-container {
      position: relative;
      height: 250px;
      width: 100%;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
      .card-body {
        padding: 1.25rem;
      }

      .icon-box {
        width: 40px;
        height: 40px;
        font-size: 1.25rem;
      }

      .activity-avatar {
        width: 36px;
        height: 36px;
      }

      .activity-badge {
        width: 16px;
        height: 16px;
        font-size: 8px;
      }
    }

    /* Custom scrollbar */
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }

    ::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb {
      background: #c1c1c1;
      border-radius: 10px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: #a8a8a8;
    }

    /* Animation for page load */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .card {
      animation: fadeIn 0.5s ease-out;
    }

    /* Custom badge styles */
    .badge {
      padding: 0.35em 0.65em;
      font-weight: 500;
      border-radius: 4px;
    }

    /* Custom button styles */
    .btn {
      border-radius: 6px;
      font-weight: 500;
      padding: 0.5rem 1rem;
    }

    .btn-sm {
      padding: 0.25rem 0.5rem;
      font-size: 0.75rem;
    }

    /* Custom form controls */
    .form-control {
      border-radius: 6px;
      padding: 0.5rem 0.75rem;
      border: 1px solid #e2e8f0;
    }

    .form-control:focus {
      border-color: #a3bffa;
      box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // User Growth Chart
      const ctx = document.getElementById('userGrowthChart').getContext('2d');

      // Sample data - replace with actual data from your backend
      const userGrowthChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
          datasets: [{
            label: 'New Users',
            data: [1200, 1900, 1500, 2500, 2200, 3000, 3500, 4000, 3800, 4200, 4500, 5000],
            borderColor: '#667eea',
            backgroundColor: 'rgba(102, 126, 234, 0.1)',
            borderWidth: 2,
            fill: true,
            tension: 0.4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              display: false
            },
            tooltip: {
              backgroundColor: '#fff',
              titleColor: '#2c2e3e',
              bodyColor: '#6c7293',
              borderColor: '#e9ecef',
              borderWidth: 1,
              padding: 10
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              grid: {
                drawBorder: false,
                color: '#f3f3f3'
              },
              ticks: {
                stepSize: 1000,
                color: '#6c7293'
              }
            },
            x: {
              grid: {
                display: false,
                drawBorder: false
              },
              ticks: {
                color: '#6c7293'
              }
            }
          }
        }
      });

      // Handle period filter change
      document.querySelectorAll('[data-period]').forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault();
          const period = this.getAttribute('data-period');

          // Update active state
          document.querySelectorAll('[data-period]').forEach(link => {
            link.classList.remove('active');
          });
          this.classList.add('active');

          // Update button text
          document.querySelector('#userGrowthDropdown').textContent = this.textContent;

          // Here you would typically make an AJAX call to get new data
          // For now, we'll just update the chart with sample data
          let newData;

          switch(period) {
            case 'week':
              newData = [500, 600, 700, 800, 900, 1000, 1100];
              userGrowthChart.data.labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
              break;
            case 'month':
              newData = [1200, 1900, 1500, 2500, 2200, 3000, 3500, 4000, 3800, 4200, 4500, 5000];
              userGrowthChart.data.labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
              break;
            case 'year':
              newData = [10000, 15000, 20000, 25000, 30000, 35000, 40000, 45000, 50000, 55000, 60000, 65000];
              userGrowthChart.data.labels = ['2013', '2014', '2015', '2016', '2017', '2018', '2019', '2020', '2021', '2022', '2023', '2024'];
              break;
          }

          userGrowthChart.data.datasets[0].data = newData;
          userGrowthChart.update();
        });
      });
    });
  </script>

 @endsection
