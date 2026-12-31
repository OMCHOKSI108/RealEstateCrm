<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class Tenant extends Model
{
    use HasFactory;
    protected $hidden = \App\Support\Constants::DATA_MAPS['APP_MODELS_TENANT_HIDDEN'];
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_TENANT_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_TENANT_CASTS'];
    }
    /**
     * Check if the tenant wants a specific notification type.
     * Defaults to true if the key is missing from preferences.
     */
    public function wantsNotification(string $type): bool
    {
        $prefs = $this->notification_preferences ?? [];
        return $prefs[$type] ?? true;
    }
    public function isWholesale(): bool
    {
        return ($this->business_mode ?? \App\Support\Constants::ENUM_WHOLESALE) === \App\Support\Constants::ENUM_WHOLESALE;
    }
    public function isRealEstate(): bool
    {
        return $this->business_mode === \App\Support\Constants::ENUM_REALESTATE;
    }
    /** Identify explicitly seeded workspaces, including the original demo installs. */
    public function hasDemoWorkspaceData(): bool
    {
        $options = $this->custom_options ?? [];
        if (array_key_exists('demo_data_loaded', $options)) {
            return (bool) $options['demo_data_loaded'];
        }
        return in_array($this->slug, ['apex-wholesale', 'pinnacle-realty'], true) && in_array($this->email, ['admin@demo.com', 'agent@demo.com'], true);
    }
    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
    public function deals()
    {
        return $this->hasMany(Deal::class);
    }
    public function buyers()
    {
        return $this->hasMany(Buyer::class);
    }
}
