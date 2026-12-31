<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\OpenHouse;
use App\Models\Showing;
use App\Models\Task;
use App\Services\BusinessModeService;
use Illuminate\Http\Request;
class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }
    /**
     * Return events as JSON for the calendar (AJAX).
     */
    public function events(Request $request)
    {
        $user = auth()->user();
        $start = \Illuminate\Support\Carbon::parse($request->input('start'))->startOfDay();
        $end = \Illuminate\Support\Carbon::parse($request->input('end'))->startOfDay();
        $events = collect();
        // Tasks
        $tasksQuery = Task::with(\App\Support\Constants::ENUM_LEAD)->whereBetween('due_date', [$start, $end]);
        if (!$user->isAdmin()) {
            $tasksQuery->where('agent_id', $user->id);
        }
        $tasks = $tasksQuery->get()->map(fn($task) => ['id' => 'task-' . $task->id, 'title' => $task->title, \App\Support\Constants::ENUM_DATE => $task->due_date->format('Y-m-d'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_TASK, 'color' => $task->is_completed ? \App\Support\Constants::ENUM_GREEN : ($task->is_overdue ? \App\Support\Constants::ENUM_RED : \App\Support\Constants::ENUM_BLUE), \App\Support\Constants::ENUM_COMPLETED => $task->is_completed, 'url' => $task->lead_id ? url("/leads/{$task->lead_id}") : null]);
        $events = $events->merge($tasks);
        // Activities (meetings and calls only for calendar)
        $activitiesQuery = Activity::with(\App\Support\Constants::ENUM_AGENT)->whereIn(\App\Support\Constants::ENUM_TYPE, [\App\Support\Constants::ENUM_MEETING, \App\Support\Constants::ENUM_CALL])->whereNotNull('logged_at')->whereBetween('logged_at', [$start, $end]);
        if (!$user->isAdmin()) {
            $activitiesQuery->where('agent_id', $user->id);
        }
        $activities = $activitiesQuery->get()->map(fn($activity) => ['id' => 'activity-' . $activity->id, 'title' => ucfirst($activity->type) . ($activity->subject ? ': ' . $activity->subject : ''), \App\Support\Constants::ENUM_DATE => $activity->logged_at->format('Y-m-d'), \App\Support\Constants::ENUM_TYPE => $activity->type, 'color' => $activity->type === \App\Support\Constants::ENUM_MEETING ? \App\Support\Constants::ENUM_PURPLE : \App\Support\Constants::ENUM_CYAN, 'url' => $activity->lead_id ? url("/leads/{$activity->lead_id}") : ($activity->deal_id ? url("/pipeline/{$activity->deal_id}") : null)]);
        $events = $events->merge($activities);
        // Showings (real estate mode only)
        if (BusinessModeService::isRealEstate()) {
            $showingsQuery = Showing::with(\App\Support\Constants::ENUM_PROPERTY)->where(\App\Support\Constants::ENUM_STATUS, \App\Support\Constants::ENUM_SCHEDULED)->whereDate('showing_date', '>=', $start)->whereDate('showing_date', '<=', $end);
            if (!$user->isAdmin()) {
                $showingsQuery->where('agent_id', $user->id);
            }
            $showingEvents = $showingsQuery->get()->map(fn($s) => ['id' => 'showing-' . $s->id, 'title' => __('Showing') . ': ' . ($s->property->address ?? ''), \App\Support\Constants::ENUM_DATE => $s->showing_date->format('Y-m-d'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_SHOWING, 'color' => \App\Support\Constants::ENUM_ORANGE, 'url' => url("/showings/{$s->id}")]);
            $events = $events->merge($showingEvents);
            // Open Houses
            $openHouseQuery = OpenHouse::with(\App\Support\Constants::ENUM_PROPERTY)->whereIn(\App\Support\Constants::ENUM_STATUS, [\App\Support\Constants::ENUM_SCHEDULED, \App\Support\Constants::ENUM_ACTIVE])->whereDate('event_date', '>=', $start)->whereDate('event_date', '<=', $end);
            if (!$user->isAdmin()) {
                $openHouseQuery->where('agent_id', $user->id);
            }
            $openHouseEvents = $openHouseQuery->get()->map(fn($oh) => ['id' => 'openhouse-' . $oh->id, 'title' => __('Open House') . ': ' . ($oh->property->address ?? ''), \App\Support\Constants::ENUM_DATE => $oh->event_date->format('Y-m-d'), \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::ENUM_OPEN_HOUSE, 'color' => \App\Support\Constants::ENUM_TEAL, 'url' => url("/open-houses/{$oh->id}")]);
            $events = $events->merge($openHouseEvents);
        }
        return response()->json($events->values());
    }
}
