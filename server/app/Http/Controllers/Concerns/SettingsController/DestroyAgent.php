<?php

namespace App\Http\Controllers\Concerns\SettingsController;

trait DestroyAgent
{
    /**
     * Permanently delete a team member, handing their work to another user.
     *
     * Every agent_id foreign key on leads, deals, tasks, activities, showings
     * and open houses cascades on delete, so the rows must be reassigned inside
     * the same transaction as the delete - dropping the user first would take
     * their entire book of business with them.
     *
     * Deletion (rather than deactivation alone) is what frees the email
     * address: users.email is globally unique and the table has no soft
     * deletes, so a deactivated member holds their address forever.
     */
    public function destroyAgent(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        $this->authorize('manageTeamMember', $user);
        if ($user->id === auth()->id()) {
            return redirect()->route('settings.index', ['tab' => 'team'])->with('error', __('You cannot delete your own account.'));
        }
        $tenantId = auth()->user()->tenant_id;
        $remainingAdmins = \App\Models\User::withoutGlobalScopes()->where('tenant_id', $tenantId)->where('id', '!=', $user->id)->whereHas('role', fn($q) => $q->where('name', \App\Support\Constants::ENUM_ADMIN))->count();
        if ($user->isAdmin() && $remainingAdmins === 0) {
            return redirect()->route('settings.index', ['tab' => 'team'])->with('error', __('You cannot delete the last admin of this workspace.'));
        }
        $validated = $request->validate(['reassign_to' => [\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'], 'integer', \Illuminate\Validation\Rule::notIn([$user->id]), \Illuminate\Validation\Rule::exists('users', 'id')->where(fn($q) => $q->where('tenant_id', $tenantId))]], ['reassign_to.required' => __('Choose who should inherit this member\'s records.'), 'reassign_to.not_in' => __('Records cannot be reassigned to the member being deleted.')]);
        $newOwnerId = (int) $validated['reassign_to'];
        $deleted = ['name' => $user->name, \App\Support\Constants::ENUM_EMAIL => $user->email, 'role' => $user->role->name ?? null];
        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $newOwnerId, $tenantId) {
            foreach ([\App\Support\Constants::ENUM_LEADS, \App\Support\Constants::ENUM_DEALS, 'tasks', 'activities', \App\Support\Constants::ENUM_SHOWINGS, 'open_houses'] as $table) {
                if (!\Illuminate\Support\Facades\Schema::hasTable($table) || !\Illuminate\Support\Facades\Schema::hasColumn($table, 'agent_id')) {
                    continue;
                }
                $query = \Illuminate\Support\Facades\DB::table($table)->where('agent_id', $user->id);
                if (\Illuminate\Support\Facades\Schema::hasColumn($table, 'tenant_id')) {
                    $query->where('tenant_id', $tenantId);
                }
                $query->update(['agent_id' => $newOwnerId]);
            }
            // Lead claims are transient per-agent offers, not business records.
            if (\Illuminate\Support\Facades\Schema::hasTable('lead_claims')) {
                \Illuminate\Support\Facades\DB::table('lead_claims')->where('agent_id', $user->id)->delete();
            }
            // Notifications are personal and would otherwise be orphaned.
            if (\Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                \Illuminate\Support\Facades\DB::table('notifications')->where('notifiable_type', \App\Models\User::class)->where('notifiable_id', $user->id)->delete();
            }
            $user->delete();
        });
        \App\Models\AuditLog::log('agent.deleted', null, $deleted, ['reassigned_to' => $newOwnerId]);
        return redirect()->route('settings.index', ['tab' => 'team'])->with('success', __('Team member deleted. Their records were reassigned and :email can be used again.', [\App\Support\Constants::ENUM_EMAIL => $deleted[\App\Support\Constants::ENUM_EMAIL]]));
    }
}
