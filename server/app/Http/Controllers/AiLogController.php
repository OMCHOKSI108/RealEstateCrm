<?php

namespace App\Http\Controllers;

use App\Models\AiLog;
use Illuminate\Http\Request;
class AiLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AiLog::with([\App\Support\Constants::ENUM_USER, 'subject'])->latest();
        if ($request->filled(\App\Support\Constants::ENUM_TYPE)) {
            $query->where(\App\Support\Constants::ENUM_TYPE, $request->type);
        }
        if ($request->filled('user_id')) {
            if ($request->user_id === \App\Support\Constants::ENUM_SYSTEM) {
                $query->whereNull('user_id');
            } else {
                $query->where('user_id', $request->user_id);
            }
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('prompt_summary', 'like', "%{$search}%")->orWhere('result', 'like', "%{$search}%");
            });
        }
        $logs = $query->paginate(\App\Support\Constants::QUERY_LIMITS['PAGINATE_25']);
        $types = AiLog::distinct()->pluck(\App\Support\Constants::ENUM_TYPE)->sort()->values();
        $users = \App\Models\User::withoutGlobalScopes()->where('tenant_id', auth()->user()->tenant_id)->orderBy('name')->get(['id', 'name']);
        return view('ai-log.index', compact('logs', 'types', 'users'));
    }
    public function show(AiLog $aiLog)
    {
        $aiLog->load([\App\Support\Constants::ENUM_USER, 'subject']);
        return view('ai-log.show', compact('aiLog'));
    }
}
