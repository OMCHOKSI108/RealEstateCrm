<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait ApiLogs
{
    public function apiLogs()
    {
        $logs = \Illuminate\Support\Facades\DB::table('api_logs')->where('tenant_id', auth()->user()->tenant_id)->orderByDesc('created_at')->limit(\App\Support\Constants::QUERY_LIMITS['LIMIT_100'])->get()->map(function ($log) {
            return ['method' => $log->method, 'path' => $log->path, \App\Support\Constants::ENUM_STATUS => $log->status_code, 'ip' => $log->ip_address, 'duration' => $log->duration_ms . 'ms', \App\Support\Constants::ENUM_DATE => \Carbon\Carbon::parse($log->created_at)->diffForHumans()];
        });
        return response()->json(['logs' => $logs]);
    }
}
