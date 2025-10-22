@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-calendar-day me-2"></i>
                    Daily Activities Overview
                </h4>
                <span class="badge bg-light text-dark fs-6">{{ $viewDate->format('F d, Y') }}</span>
            </div>
            <div class="card-body">
                <!-- Date Filter -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <form action="{{ route('activities.daily-view') }}" method="GET" class="d-flex gap-2">
                            <input type="date" name="date" class="form-control" 
                                   value="{{ $viewDate->format('Y-m-d') }}" 
                                   max="{{ \Carbon\Carbon::today()->format('Y-m-d') }}">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter me-1"></i> View Date
                            </button>
                        </form>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <div class="btn-group">
                            <a href="{{ route('activities.daily-view', ['date' => $viewDate->copy()->subDay()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary">
                                <i class="fas fa-chevron-left me-1"></i> Previous
                            </a>
                            <a href="{{ route('activities.daily-view', ['date' => \Carbon\Carbon::today()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-primary">
                                Today
                            </a>
                            @if($viewDate->format('Y-m-d') < \Carbon\Carbon::today()->format('Y-m-d'))
                            <a href="{{ route('activities.daily-view', ['date' => $viewDate->copy()->addDay()->format('Y-m-d')]) }}" 
                               class="btn btn-outline-secondary">
                                Next <i class="fas fa-chevron-right ms-1"></i>
                            </a>
                            @endif
                        </div>
                    </div>
                </div>

                @if($activities->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">No activities found</h4>
                        <p class="text-muted">No activities were recorded for {{ $viewDate->format('F d, Y') }}</p>
                        <a href="{{ route('activities.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Activity
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Activity</th>
                                    <th>Description</th>
                                    <th>Updates</th>
                                    <th>Current Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activities as $activity)
                                    @php
                                        $latestUpdate = $activity->updates->sortByDesc('updated_at')->first();
                                        $status = $latestUpdate ? $latestUpdate->status : 'pending';
                                        $statusColor = $status === 'done' ? 'success' : 'warning';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $activity->title }}</strong>
                                        </td>
                                        <td>
                                            @if($activity->description)
                                                <small class="text-muted">{{ $activity->description }}</small>
                                            @else
                                                <span class="text-muted fst-italic">No description</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                @foreach($activity->updates->sortByDesc('updated_at')->take(3) as $update)
                                                    <small class="text-muted">
                                                        <i class="fas fa-clock me-1"></i>
                                                        {{ $update->updated_at->format('h:i A') }} - 
                                                        {{ $update->user->name }}: 
                                                        <span class="badge bg-{{ $update->status === 'done' ? 'success' : 'warning' }} ms-1">
                                                            {{ ucfirst($update->status) }}
                                                        </span>
                                                        @if($update->remarks)
                                                            <br><span class="fst-italic ms-2">"{{ $update->remarks }}"</span>
                                                        @endif
                                                    </small>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $statusColor }} fs-6">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="mb-2">
                            <i class="fas fa-chart-pie me-2"></i>Daily Summary
                        </h6>
                        @php
                            $doneCount = 0;
                            $pendingCount = 0;
                            foreach ($activities as $activity) {
                                $latestUpdate = $activity->updates->sortByDesc('updated_at')->first();
                                if ($latestUpdate && $latestUpdate->status === 'done') {
                                    $doneCount++;
                                } else {
                                    $pendingCount++;
                                }
                            }
                            $total = $activities->count();
                            $completionRate = $total > 0 ? round(($doneCount / $total) * 100) : 0;
                        @endphp
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="border-end">
                                    <h4 class="text-primary mb-0">{{ $total }}</h4>
                                    <small class="text-muted">Total Activities</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border-end">
                                    <h4 class="text-success mb-0">{{ $doneCount }}</h4>
                                    <small class="text-muted">Completed</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div>
                                    <h4 class="text-warning mb-0">{{ $pendingCount }}</h4>
                                    <small class="text-muted">Pending</small>
                                </div>
                            </div>
                        </div>
                        @if($total > 0)
                            <div class="mt-3">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ $completionRate }}%" 
                                         aria-valuenow="{{ $completionRate }}" aria-valuemin="0" aria-valuemax="100">
                                    </div>
                                </div>
                                <small class="text-muted">{{ $completionRate }}% completed</small>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection