<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ActivityUpdate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActivityController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        
        $activities = Activity::whereDate('activity_date', $today)->with(['updates' => function($query) {
                $query->latest()->limit(1);
            }, 'updates.user'])->orderBy('created_at', 'desc')->get();

        return view('activities.index', compact('activities'));
    }

    public function create()
    {
        return view('activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
        ]);

        $validated['activity_date'] = Carbon::parse($validated['activity_date'])->toDateString();

        $activity = Activity::create($validated);

        ActivityUpdate::create([
            'activity_id' => $activity->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
            'remarks' => 'Initial creation'
        ]);

        return redirect()->route('activities.index')
            ->with('success', 'Activity created successfully!');
    }

    public function updateStatus(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,done',
            'remarks' => 'nullable|string|max:500',
        ]);

        ActivityUpdate::create([
            'activity_id' => $activity->id,
            'user_id' => Auth::id(),
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        return redirect()->route('activities.index')
            ->with('success', 'Activity status updated successfully!');
    }

    public function destroy(Activity $activity)
    {
        try {
            $activity->updates()->delete();
            $activity->delete();

            return redirect()->route('activities.index')->with('success', 'Activity deleted successfully!');
        } 
        catch (\Exception $e) {
            return redirect()->route('activities.index')->with('error', 'Failed to delete activity. Please try again.');
        }
    }

    public function dailyView(Request $request, $date = null)
    {
        $date = $date ?? $request->input('date', Carbon::today()->toDateString());
        $viewDate = Carbon::parse($date);
        
        $activities = Activity::whereDate('activity_date', $viewDate->toDateString())->with(['updates.user'])->orderBy('created_at', 'desc')->get();

        return view('activities.daily-view', compact('activities', 'viewDate'));
    }

    public function reports(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->subWeek()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $activities = Activity::whereBetween('activity_date', [$startDate, $endDate])
            ->with(['updates' => function($query) {
                $query->latest()->limit(1);
            }, 'updates.user'])
            ->orderBy('activity_date', 'desc')
            ->get();

        return view('activities.reports', compact('activities', 'startDate', 'endDate'));
    }
}