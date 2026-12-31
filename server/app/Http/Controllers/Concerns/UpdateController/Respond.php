<?php

namespace App\Http\Controllers\Concerns\UpdateController;

trait Respond
{
    private function respond(\Illuminate\Http\Request $request, string $message, string $level = 'success', array $extra = [], ?int $statusCode = null)
    {
        $redirectUrl = route('settings.index', ['tab' => \App\Support\Constants::ENUM_SYSTEM]);
        if ($request->expectsJson()) {
            return response()->json(array_merge(['success' => $level === 'success', 'level' => $level, 'message' => $message, 'redirect_url' => $redirectUrl], $extra), $statusCode ?? ($level === 'success' ? 200 : 422));
        }
        return redirect($redirectUrl)->with($level, $message);
    }
}
