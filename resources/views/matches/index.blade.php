@extends('layouts.frontend')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-3">Your Matches</h1>
            <p class="text-muted">Connect with people who are interested in you</p>
        </div>
    </div>

    <!-- Mutual Matches Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Mutual Matches</h4>
                <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            
            @if(count($mutualMatches) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;"></th>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Matched</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($mutualMatches as $match)
                            <tr>
                                <td>
                                    <img src="{{ $match['image'] }}" class="rounded-circle" width="40" height="40" alt="{{ $match['name'] }}" style="object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $match['name'] }}, {{ $match['age'] }}</div>
                                </td>
                                <td>
                                    <i class="fas fa-map-marker-alt text-muted me-1"></i> {{ $match['location'] }}
                                </td>
                                <td>
                                    <span class="badge bg-success">
                                        <i class="fas fa-heart me-1"></i> Matched
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">
                                        <i class="far fa-clock me-1"></i> {{ $match['matched_at']->diffForHumans() }}
                                    </small>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary">
                                            <i class="far fa-comment-dots me-1"></i> Message
                                        </button>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>View Profile</a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#"><i class="fas fa-times me-2"></i>Unmatch</a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-light rounded-3">
                    <div class="mb-3">
                        <i class="fas fa-inbox fa-3x text-muted"></i>
                    </div>
                    <h5>No matches yet</h5>
                    <p class="text-muted">Keep swiping to find your perfect match!</p>
                    <a href="{{ route('browse') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Browse Profiles
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Suggested Matches Section -->
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0">Suggested Matches</h4>
                <a href="#" class="btn btn-sm btn-outline-primary">See More</a>
            </div>
            
            @if(count($suggestedMatches) > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;"></th>
                                <th>Name</th>
                                <th>Location</th>
                                <th>Match Score</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($suggestedMatches as $suggestion)
                            <tr>
                                <td>
                                    <img src="{{ $suggestion['image'] }}" class="rounded-circle" width="40" height="40" alt="{{ $suggestion['name'] }}" style="object-fit: cover;">
                                </td>
                                <td>
                                    <div class="fw-medium">{{ $suggestion['name'] }}, {{ $suggestion['age'] }}</div>
                                </td>
                                <td>
                                    <i class="fas fa-map-marker-alt text-muted me-1"></i> {{ $suggestion['location'] }}
                                </td>
                                <td>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning" role="progressbar" 
                                             style="width: {{ $suggestion['compatibility'] }}%" 
                                             aria-valuenow="{{ $suggestion['compatibility'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $suggestion['compatibility'] }}% Match</small>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <button class="btn btn-sm btn-outline-primary ms-1">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 bg-light rounded-3">
                    <div class="mb-3">
                        <i class="fas fa-user-friends fa-3x text-muted"></i>
                    </div>
                    <h5>No suggestions right now</h5>
                    <p class="text-muted">Complete your profile to get better matches</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary">
                        <i class="fas fa-user-edit me-2"></i>Edit Profile
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@push('styles')
<style>
    .table > :not(caption) > * > * {
        padding: 1rem 1rem;
    }
    .table-hover > tbody > tr:hover {
        --bs-table-accent-bg: rgba(102, 126, 234, 0.05);
    }
    .progress {
        width: 100px;
        background-color: #e9ecef;
    }
    .btn-outline-primary {
        border-color: #667eea;
        color: #667eea;
    }
    .btn-outline-primary:hover {
        background: #667eea;
        border-color: #667eea;
    }
    .btn-primary {
        background: #667eea;
        border-color: #667eea;
    }
    .btn-primary:hover {
        background: #5a67d8;
        border-color: #5a67d8;
    }
</style>
@endpush
@endsection