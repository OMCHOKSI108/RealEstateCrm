<?php

namespace App\Http\Controllers\Concerns\AiController;

trait TestConnection
{
    /**
     * POST /ai/test-connection
     * Test the AI provider connection.
     */
    public function testConnection()
    {
        $ai = $this->ai();
        if (!$ai->isAvailable()) {
            return response()->json(['error' => 'AI is not configured.'], 422);
        }
        try {
            $ok = $ai->testConnection();
            return response()->json(['success' => $ok, 'message' => $ok ? __('Connection successful!') : __('Connection failed. Check your API key and provider settings.')]);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('AI connection test failed', ['error' => $e->getMessage()]);
            return response()->json(['success' => false, 'message' => __('Connection failed. Check your API key and provider settings.')]);
        }
    }
}
