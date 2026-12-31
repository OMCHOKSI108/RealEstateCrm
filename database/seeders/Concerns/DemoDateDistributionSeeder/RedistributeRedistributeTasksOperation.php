<?php

namespace Database\Seeders\Concerns\DemoDateDistributionSeeder;

trait RedistributeRedistributeTasksOperation
{
    private function redistributeRedistributeTasks($startDate, $endDate, $lead, $baseDate)
    {
        // ── Redistribute Tasks ──
        // Mix of completed (past) and upcoming (future) tasks
        $tasks = \App\Models\Task::orderBy('id')->get();
        $totalTasks = $tasks->count();
        foreach ($tasks as $index => $task) {
            $lead = \App\Models\Lead::find($task->lead_id);
            $baseDate = $lead ? \Carbon\Carbon::parse($lead->created_at) : $startDate;
            // 60% completed tasks in the past, 20% overdue, 20% upcoming
            $rand = $index / $totalTasks;
            if ($rand < 0.6) {
                // Completed task in the past
                $dueDate = $this->randomDateInRange($baseDate, min($endDate, $baseDate->copy()->addDays(rand(3, 30))));
                $isCompleted = true;
            } elseif ($rand < 0.8) {
                // Overdue (past due, not completed)
                $dueDate = $this->randomDateInRange(\Carbon\Carbon::now()->subDays(14), \Carbon\Carbon::now()->subDays(1));
                $isCompleted = false;
            } else {
                // Upcoming (future due date, not completed)
                $dueDate = $this->randomDateInRange(\Carbon\Carbon::now(), \Carbon\Carbon::now()->addDays(14));
                $isCompleted = false;
            }
            \Illuminate\Support\Facades\DB::table('tasks')->where('id', $task->id)->update(['due_date' => $dueDate->toDateString(), 'is_completed' => $isCompleted, 'created_at' => min($dueDate, $baseDate)->subDays(rand(0, 3)), 'updated_at' => $isCompleted ? $dueDate : \Carbon\Carbon::now()]);
        }
    }
}
