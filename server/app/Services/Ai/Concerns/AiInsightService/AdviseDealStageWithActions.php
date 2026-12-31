<?php

namespace App\Services\Ai\Concerns\AiInsightService;

trait AdviseDealStageWithActions
{
    public function adviseDealStageWithActions(\App\Models\Deal $deal): array
    {
        $deal->load(['lead.property', 'lead.activities', \App\Support\Constants::ENUM_AGENT, 'buyerMatches']);
        $daysInStage = $deal->stage_changed_at ? (int) now()->diffInDays($deal->stage_changed_at, true) : '?';
        $feeLabel = \App\Services\BusinessModeService::isRealEstate() ? 'Commission' : 'Assignment Fee';
        $feeValue = \App\Services\BusinessModeService::isRealEstate() ? $deal->total_commission ?? 0 : $deal->assignment_fee ?? 0;
        $context = "Deal: {$deal->title}\nCurrent Stage: {$deal->stage}\nDays in current stage: {$daysInStage}\n";
        $context .= "Contract Price: " . $this->fmt($deal->contract_price ?? 0) . "\n";
        $context .= "{$feeLabel}: " . $this->fmt($feeValue) . "\n";
        if ($deal->closing_date) {
            $daysToClose = (int) now()->diffInDays($deal->closing_date, false);
            $context .= "Closing Date: {$deal->closing_date} ({$daysToClose} days " . ($daysToClose >= 0 ? 'away' : 'overdue') . ")\n";
        }
        if ($deal->due_diligence_end_date && !\App\Services\BusinessModeService::isRealEstate()) {
            $ddDays = (int) now()->diffInDays($deal->due_diligence_end_date, false);
            $context .= "DD Deadline: {$deal->due_diligence_end_date} ({$ddDays} days " . ($ddDays >= 0 ? 'remaining' : 'past') . ")\n";
        }
        $buyerTerm = \App\Services\BusinessModeService::isRealEstate() ? 'Clients' : 'Buyers';
        $context .= "Matched {$buyerTerm}: {$deal->buyerMatches->count()}\n";
        $recentActivities = $deal->lead?->activities?->sortByDesc('logged_at')->take(\App\Support\Constants::QUERY_LIMITS['TAKE_5'])->map(fn($activity) => $activity->type . ': ' . $activity->subject)->implode(', ');
        if ($recentActivities) {
            $context .= "Recent Activity: {$recentActivities}\n";
        }
        $stageList = \App\Models\Deal::stages();
        $stages = implode(', ', array_keys($stageList));
        $stageOrder = array_keys($stageList);
        $currentIdx = array_search($deal->stage, $stageOrder);
        $nextStage = $currentIdx !== false && isset($stageOrder[$currentIdx + 1]) ? $stageOrder[$currentIdx + 1] : null;
        $prevStage = $currentIdx !== false && $currentIdx > 0 ? $stageOrder[$currentIdx - 1] : null;
        $context .= "\nAvailable stages in order: " . implode(' → ', array_map(fn($k) => "{$k} ({$stageList[$k]})", $stageOrder)) . "\n";
        if ($nextStage) {
            $context .= "Next stage would be: {$nextStage} ({$stageList[$nextStage]})\n";
        }
        if ($prevStage) {
            $context .= "Previous stage was: {$prevStage} ({$stageList[$prevStage]})\n";
        }
        $system = "You are a " . self::modeLabel() . " deal STAGE ADVISOR. Your primary job is to recommend whether this deal should MOVE TO A DIFFERENT STAGE. This is different from general deal analysis.\n\nYou MUST:\n1) Assess whether the deal is in the RIGHT stage or should move forward/backward\n2) ALWAYS recommend a specific stage change as your FIRST action — either advancing to the next stage, staying (explain why), or moving back if needed\n3) Provide 1-2 supporting tasks to prepare for the stage transition\n4) Flag any blockers preventing stage advancement\n\nBe concise and actionable. Use bullet points.\n\nAfter your advice, output a line containing only \"---ACTIONS---\" followed by a JSON array of recommended actions. The FIRST action MUST be a stage_change. Each action is an object with: \"type\" (one of: stage_change, create_task, add_note), \"label\" (short description), and type-specific fields:\n- stage_change: \"stage\" (one of: {$stages}) — this MUST be your first action\n- create_task: \"title\" (task description), \"due_days\" (integer, days from now), \"priority\" (low/medium/high)\n- add_note: \"text\" (the note content)\nInclude 2-4 items total, always starting with a stage_change. Example:\n---ACTIONS---\n[{\"type\":\"stage_change\",\"label\":\"Advance to Under Contract\",\"stage\":\"under_contract\"},{\"type\":\"create_task\",\"label\":\"Send contract to seller\",\"title\":\"Send purchase agreement to seller for signature\",\"due_days\":1,\"priority\":\"high\"}]";
        $raw = $this->provider->chat($system, $context);
        return self::parseStageAdviceResponse($raw, $deal->stage, $nextStage);
    }
}
