@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h3 mb-1">
                    <i class="fas fa-tasks text-primary me-2"></i>
                    Today's Activities
                </h2>
                <p class="text-muted mb-0">{{ \Carbon\Carbon::today()->format('F d, Y') }}</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('activities.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> New Activity
                </a>
                <a href="{{ route('activities.reports') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-chart-bar me-1"></i> Reports
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($activities->isEmpty())
            <div class="text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-clipboard-list fa-3x text-muted"></i>
                </div>
                <h4 class="text-muted">No activities for today</h4>
                <p class="text-muted mb-4">Get started by creating your first activity</p>
                <a href="{{ route('activities.create') }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create Activity
                </a>
            </div>
        @else
            <div class="row g-4">
                @foreach($activities as $activity)
                    @php
                        $latestUpdate = $activity->updates->first();
                        $status = $latestUpdate ? $latestUpdate->status : 'pending';
                        $statusColor = $status === 'done' ? 'success' : 'warning';
                    @endphp
                    
                    <div class="col-xl-4 col-lg-6 col-md-6">
                        <div class="card activity-card h-100 shadow-sm">
                            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                                <h5 class="card-title mb-0 fw-bold text-truncate" title="{{ $activity->title }}">
                                    {{ $activity->title }}
                                </h5>
                                <span class="badge bg-{{ $statusColor }} status-badge">
                                    {{ ucfirst($status) }}
                                </span>
                            </div>
                            
                            <div class="card-body">
                                @if($activity->description)
                                    <p class="card-text text-muted mb-3">{{ $activity->description }}</p>
                                @endif
                                
                                <div class="activity-meta">
                                    @if($latestUpdate)
                                        <div class="d-flex flex-column gap-1">
                                            <small class="text-muted">
                                                <i class="fas fa-clock me-1"></i>
                                                <strong>Last Update:</strong> 
                                                {{ $latestUpdate->updated_at->format('h:i A') }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-user me-1"></i>
                                                <strong>By:</strong> {{ $latestUpdate->user->name }}
                                            </small>
                                            @if($latestUpdate->remarks)
                                                <small class="text-muted">
                                                    <i class="fas fa-comment me-1"></i>
                                                    <strong>Remarks:</strong> 
                                                    <span class="fst-italic">"{{ $latestUpdate->remarks }}"</span>
                                                </small>
                                            @endif
                                        </div>
                                    @else
                                        <small class="text-muted fst-italic">
                                            <i class="fas fa-info-circle me-1"></i>
                                            No updates recorded
                                        </small>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="card-footer bg-transparent">
                                <form action="{{ route('activities.updateStatus', $activity) }}" method="POST" class="update-form">
                                    @csrf
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-5">
                                            <label class="form-label small fw-bold mb-1">Status</label>
                                            <select name="status" class="form-select form-select-sm" required>
                                                <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                <option value="done" {{ $status === 'done' ? 'selected' : '' }}>Done</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label class="form-label small fw-bold mb-1">Remarks</label>
                                            <input type="text" name="remarks" 
                                                   class="form-control form-control-sm" 
                                                   placeholder="Add remarks...">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="submit" class="btn btn-sm btn-outline-primary w-100" title="Update Status">
                                                <i class="fas fa-save"></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <div class="mt-2 d-flex justify-content-between align-items-center">
                                    <a href="{{ route('activities.daily-view', ['date' => $activity->activity_date]) }}" 
                                       class="btn btn-sm btn-link text-decoration-none p-0">
                                        <i class="fas fa-history me-1"></i> View Full History
                                    </a>
                                    <form action="{{ route('activities.destroy', $activity) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this activity? This action cannot be undone.');"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none p-0" title="Delete Activity">
                                            <i class="fas fa-trash-alt me-1"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<style>
.activity-card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: 1px solid #e0e0e0;
}

.activity-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
}

.status-badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
}

.activity-meta {
    border-top: 1px solid #f0f0f0;
    padding-top: 0.75rem;
}

.card-footer {
    border-top: 1px solid #f0f0f0;
}
</style>
@endsection