<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use App\Services\BusinessModeService;
use App\Services\DemoWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
class OnboardingController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403);
        $tenant = $user->tenant;
        $hasCompanyProfile = (bool) ($tenant->custom_options['workspace_profile_completed'] ?? false);
        $step = $hasCompanyProfile ? max(1, min(3, $request->integer('step', 2))) : 1;
        $roleNames = BusinessModeService::getRoles($tenant);
        $roles = Role::where(function ($query) use ($tenant, $roleNames) {
            $query->where(fn($system) => $system->where('is_system', true)->whereIn('name', $roleNames))->orWhere('tenant_id', $tenant->id);
        })->orderBy('display_name')->get();
        $teamMembers = User::where('tenant_id', $tenant->id)->whereKeyNot($user->id)->with('role')->orderBy('name')->get();
        $isDemoWorkspace = $tenant->hasDemoWorkspaceData();
        return view('onboarding.index', compact(\App\Support\Constants::ENUM_USER, 'tenant', 'step', \App\Support\Constants::ENUM_ROLES, 'teamMembers', 'isDemoWorkspace', 'hasCompanyProfile'));
    }
    public function saveCompany(Request $request)
    {
        abort_unless($request->user()->isAdmin(), 403);
        $data = $request->validate(['admin_name' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], 'string', \App\Support\Constants::VALIDATION_RULES['MAX_255_cd5108c1']], 'company_name' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'string', \App\Support\Constants::VALIDATION_RULES['MAX_255_cd5108c1']], 'logo' => [\App\Support\Constants::VALIDATION_RULES['NULLABLE_b2bc7b4d'], 'image', 'mimes:png,jpg,jpeg,webp', \App\Support\Constants::VALIDATION_RULES['MAX_2048_b4dfe745']], 'timezone' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'timezone'], 'currency' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::in(['USD', 'INR', 'EUR', 'GBP', 'CAD', 'AUD'])]]);
        $user = $request->user();
        $tenant = $user->tenant;
        $path = null;
        $oldLogo = $tenant->logo_path;
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            if ($path === false) {
                return back()->withInput()->withErrors(['logo' => __('The logo could not be saved. Please try again.')]);
            }
        }
        try {
            DB::transaction(function () use ($user, $tenant, $data, $path) {
                if (filled($data['admin_name'] ?? null)) {
                    $user->update(['name' => $data['admin_name']]);
                }
                $options = $tenant->custom_options ?? [];
                $options['workspace_profile_completed'] = true;
                $tenant->fill(['name' => $data['company_name'], 'branding_name' => $data['company_name'], 'timezone' => $data['timezone'], 'currency' => $data['currency'], 'custom_options' => $options]);
                if ($path) {
                    $tenant->logo_path = $path;
                }
                $tenant->save();
                AuditLog::log('workspace.company_configured', $tenant);
            });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            throw $exception;
        }
        if ($path && $oldLogo && str_starts_with($oldLogo, 'logos/')) {
            Storage::disk('public')->delete($oldLogo);
        }
        return redirect()->route('onboarding.index', ['step' => 2])->with('success', __('Company profile saved. You can now add your team.'));
    }
    public function removeDemoData(Request $request, DemoWorkspaceService $demo)
    {
        abort_unless($request->user()->isAdmin(), 403);
        abort_unless($request->user()->tenant->hasDemoWorkspaceData(), 403);
        $request->validate(['confirmation' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], Rule::in(['REMOVE DEMO'])], 'password' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'current_password']]);
        $demo->clear($request->user());
        return redirect()->route('onboarding.index')->with('success', __('Demo workspace records removed. Your administrator account is preserved. Set up your company below.'));
    }
    public function complete(Request $request)
    {
        $user = $request->user();
        abort_unless($user->isAdmin(), 403);
        if (!($user->tenant->custom_options['workspace_profile_completed'] ?? false)) {
            return redirect()->route('onboarding.index')->withErrors(['company_name' => __('Save your company profile before continuing.')]);
        }
        DB::transaction(function () use ($user) {
            $options = $user->tenant->custom_options ?? [];
            $options['workspace_setup_completed'] = true;
            $user->tenant->update(['custom_options' => $options]);
            $user->update(['onboarding_completed' => true]);
        });
        return redirect()->route('dashboard')->with('success', __('Your workspace is ready.'));
    }
    public function skip(Request $request)
    {
        // Team creation is optional; the company profile is always required.
        return $this->complete($request);
    }
}
