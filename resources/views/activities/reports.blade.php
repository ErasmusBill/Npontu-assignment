@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-chart-bar me-2"></i>
                    Activity Reports
                </h4>
            </div>
            <div class="card-body">
              
                <div class="row mb-4">
                    <div class="col-md-8">
                        <form action="{{ route('activities.reports') }}" method="GET" class="row g-3">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label fw-bold">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" 
                                       value="{{ $startDate }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label fw-bold">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" 
                                       value="{{ $endDate }}" required>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i> Generate Report
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-4 text-md-end d-flex align-items-end justify-content-end">
                        <div class="btn-group">
                            <a href="{{ route('activities.reports', ['start_date' => \Carbon\Carbon::today()->subWeek()->format('Y-m-d'), 'end_date' => \Carbon\Carbon::today()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary btn-sm">Last 7 Days</a>
                            <a href="{{ route('activities.reports', ['start_date' => \Carbon\Carbon::today()->subMonth()->format('Y-m-d'), 'end_date' => \Carbon\Carbon::today()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary btn-sm">Last 30 Days</a>
                        </div>
                    </div>
                </div>

                @if($activities->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No data found</h4>
                        <p class="text-muted">No activities recorded for the selected date range.</p>
                    </div>
                @else
                  
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white text-center">
                                <div class="card-body py-3">
                                    <h3 class="mb-0">{{ $activities->count() }}</h3>
                                    <small>Total Activities</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white text-center">
                                <div class="card-body py-3">
                                    <h3 class="mb-0">
                                        {{ $activities->filter(function($activity) {
                                            $latest = $activity->updates->first();
                                            return $latest && $latest->status === 'done';
                                        })->count() }}
                                    </h3>
                                    <small>Completed</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-dark text-center">
                                <div class="card-body py-3">
                                    <h3 class="mb-0">
                                        {{ $activities->filter(function($activity) {
                                            $latest = $activity->updates->first();
                                            return !$latest || $latest->status === 'pending';
                                        })->count() }}
                                    </h3>
                                    <small>Pending</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white text-center">
                                <div class="card-body py-3">
                                    <h3 class="mb-0">
                                        {{ $activities->pluck('updates')->flatten()->unique('user_id')->count() }}
                                    </h3>
                                    <small>Team Members</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Activities Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>Activity</th>
                                    <th>Description</th>
                                    <th>Current Status</th>
                                    <th>Last Updated</th>
                                    <th>Updated By</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $activity)
                                    @php
                                        $latestUpdate = $activity->updates->first();
                                        $status = $latestUpdate ? $latestUpdate->status : 'pending';
                                        $statusColor = $status === 'done' ? 'success' : 'warning';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $activity->activity_date->format('M d, Y') }}</strong>
                                        </td>
                                        <td>
                                            <strong>{{ $activity->title }}</strong>
                                        </td>
                                        <td>
                                            @if($activity->description)
                                                <small class="text-muted">{{ Str::limit($activity->description, 50) }}</small>
                                            @else
                                                <span class="text-muted fst-italic">No description</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $statusColor }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($latestUpdate)
                                                <small class="text-muted">
                                                    {{ $latestUpdate->updated_at->format('M d, h:i A') }}
                                                </small>
                                            @else
                                                <span class="text-muted fst-italic">Never</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($latestUpdate)
                                                <small>{{ $latestUpdate->user->name }}</small>
                                            @else
                                                <span class="text-muted fst-italic">N/A</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($latestUpdate && $latestUpdate->remarks)
                                                <small class="text-muted">"{{ Str::limit($latestUpdate->remarks, 30) }}"</small>
                                            @else
                                                <span class="text-muted fst-italic">No remarks</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                  
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Report Summary: {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted">
                                    <strong>Date Range:</strong> 
                                    {{ \Carbon\Carbon::parse($startDate)->format('M d, Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('M d, Y') }}
                                </small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <small class="text-muted">
                                    <strong>Generated on:</strong> {{ \Carbon\Carbon::now()->format('M d, Y h:i A') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection