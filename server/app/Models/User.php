<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel;
use Illuminate\Notifications\Notifiable;
class User extends BaseModel implements \Illuminate\Contracts\Auth\Authenticatable, \Illuminate\Contracts\Auth\Access\Authorizable, \Illuminate\Contracts\Auth\CanResetPassword
{
    use \Illuminate\Auth\Authenticatable;
    use \Illuminate\Foundation\Auth\Access\Authorizable;
    use \Illuminate\Auth\Passwords\CanResetPassword;
    use \Illuminate\Auth\MustVerifyEmail;
    use HasFactory, Notifiable;
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_USER_FILLABLE'];
    protected $hidden = \App\Support\Constants::DATA_MAPS['APP_MODELS_USER_HIDDEN'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_USER_CASTS'];
    }
    protected static function booted(): void
    {
        // TenantScope is not applied to User because the auth guard must load
        // the user before any scope can resolve auth()->user(), which would
        // cause infinite recursion and memory exhaustion.
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function role()
    {
        return $this->belongsTo(Role::class);
    }
    public function hasRole(string $roleName): bool
    {
        return $this->role?->name === $roleName;
    }
    /**
     * Users who may be assigned ownership of a tenant's leads, deals and tasks.
     *
     * Covers every system role valid for the tenant's business mode - admin
     * included - plus any custom role the tenant defined itself. Restricting
     * this to non-admin system roles previously left single-user tenants with
     * nobody to assign work to.
     */
    public function scopeAssignable($query, Tenant $tenant)
    {
        $roleNames = \App\Services\BusinessModeService::getAssignableRoleNames($tenant);
        $roleIds = Role::where(function ($q) use ($tenant, $roleNames) {
            $q->where(function ($q2) use ($roleNames) {
                $q2->where('is_system', true)->whereIn('name', $roleNames);
            })->orWhere('tenant_id', $tenant->id);
        })->pluck('id');
        return $query->where('tenant_id', $tenant->id)->whereIn('role_id', $roleIds);
    }
    /**
     * Check if user has a specific permission via their role.
     */
    public function hasPermission(string $key): bool
    {
        // Admin system role always has all permissions
        if ($this->role && $this->role->is_system && $this->role->name === \App\Support\Constants::ENUM_ADMIN) {
            return true;
        }
        return $this->role && $this->role->hasPermission($key);
    }
    public function needsWorkspaceSetup(): bool
    {
        return $this->isAdmin() && (!$this->onboarding_completed || $this->tenant?->hasDemoWorkspaceData() && !($this->tenant->custom_options['workspace_setup_completed'] ?? false));
    }
    public function isAdmin(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_ADMIN);
    }
    public function isAgent(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_AGENT) || $this->isAcquisitionAgent() || $this->isListingAgent() || $this->isBuyersAgent();
    }
    public function isAcquisitionAgent(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_ACQUISITION_AGENT);
    }
    public function isDispositionAgent(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_DISPOSITION_AGENT);
    }
    public function isFieldScout(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_FIELD_SCOUT);
    }
    public function isListingAgent(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_LISTING_AGENT);
    }
    public function isBuyersAgent(): bool
    {
        return $this->hasRole(\App\Support\Constants::ENUM_BUYERS_AGENT);
    }
    /**
     * Check if user can access lead management.
     */
    public function canManageLeads(): bool
    {
        return $this->isAdmin() || $this->isAgent() || $this->isAcquisitionAgent() || $this->isListingAgent();
    }
    /**
     * Check if user can access buyer/client database.
     */
    public function canManageBuyers(): bool
    {
        return $this->isAdmin() || $this->isDispositionAgent() || $this->isBuyersAgent();
    }
}
