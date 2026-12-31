<?php

namespace App\Http\Controllers\Concerns\AiController;

trait RunAiRequest
{
    private function runAiRequest(callable $callback)
    {
        try {
            return response()->json(['success' => true] + $callback());
        } catch (\Throwable $e) {
            return response()->json(['error' => 'AI request failed: ' . $e->getMessage()], 500);
        }
    }
}
