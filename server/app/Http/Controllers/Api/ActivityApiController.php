<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\ActivityLogged;
use App\Facades\Hooks;
use App\Models\Activity;
use App\Models\Lead;
use App\Services\CustomFieldService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class ActivityApiController extends Controller
{
    public function index(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $query = Activity::withoutGlobalScopes()->where('tenant_id', $tenant->id)->with([\App\Support\Constants::ENUM_LEAD, \App\Support\Constants::ENUM_AGENT]);
        if ($request->filled('lead_id')) {
            $query->where('lead_id', $request->lead_id);
        }
        if ($request->filled(\App\Support\Constants::ENUM_TYPE)) {
            $query->where(\App\Support\Constants::ENUM_TYPE, $request->type);
        }
        if ($request->filled('agent_id')) {
            $query->where('agent_id', $request->agent_id);
        }
        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->since);
        }
        return response()->json($query->latest('logged_at')->paginate($request->integer('per_page', 25)));
    }
    public function store(Request $request)
    {
        $tenant = $request->attributes->get('tenant');
        $validTypes = CustomFieldService::getValidSlugs('activity_type', $tenant);
        $validTypes[] = \App\Support\Constants::ENUM_STAGE_CHANGE;
        $validator = Validator::make($request->all(), ['lead_id' => \App\Support\Constants::VALIDATION_RULES['REQUIRED_INTEGER_9f6679f3'], 'agent_id' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_INTEGER_7cdf1990'], \App\Support\Constants::ENUM_TYPE => \App\Support\Constants::VALIDATION_RULES['REQUIRED_IN__edbb9cee'] . implode(',', $validTypes), 'subject' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_MAX_255_ce922edf'], 'body' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_STRING_c3ac9b46'], 'logged_at' => \App\Support\Constants::VALIDATION_RULES['NULLABLE_DATE_089bf9a6']]);
        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed.', 'details' => $validator->errors()], 422);
        }
        $data = $validator->validated();
        // Verify lead belongs to tenant
        Lead::withoutGlobalScopes()->where('tenant_id', $tenant->id)->findOrFail($data['lead_id']);
        $activity = Activity::withoutGlobalScopes()->create(['tenant_id' => $tenant->id, 'lead_id' => $data['lead_id'], 'agent_id' => $data['agent_id'] ?? null, \App\Support\Constants::ENUM_TYPE => $data[\App\Support\Constants::ENUM_TYPE], 'subject' => $data['subject'] ?? null, 'body' => $data['body'] ?? null, 'logged_at' => $data['logged_at'] ?? now()]);
        event(new ActivityLogged($activity));
        Hooks::doAction('activity.logged', $activity);
        return response()->json(['success' => true, 'activity_id' => $activity->id], 201);
    }
}
