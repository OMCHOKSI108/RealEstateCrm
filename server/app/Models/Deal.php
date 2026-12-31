<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Core\BaseModel as Model;
class Deal extends Model
{
    use HasFactory;
    /**
     * Wholesale stages constant — kept for backward compatibility.
     */
    public const STAGES = \App\Support\Constants::DEAL_STAGES;
    /**
     * Get pipeline stages for the current tenant's business mode.
     */
    public static function stages(?Tenant $tenant = null): array
    {
        return \App\Services\BusinessModeService::getStages($tenant);
    }
    /**
     * Get translated stage labels for the current tenant's business mode.
     */
    public static function stageLabels(?Tenant $tenant = null): array
    {
        return \App\Services\BusinessModeService::getStageLabels($tenant);
    }
    /**
     * Get translated label for a single stage.
     */
    public static function stageLabel(string $stage, ?Tenant $tenant = null): string
    {
        return \App\Services\BusinessModeService::getStageLabel($stage, $tenant);
    }
    protected $fillable = \App\Support\Constants::DATA_MAPS['APP_MODELS_DEAL_FILLABLE'];
    protected function casts(): array
    {
        return \App\Support\Constants::DATA_MAPS['APP_MODELS_DEAL_CASTS'];
    }
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope());
        static::creating(function (Deal $deal) {
            if (!$deal->stage_changed_at) {
                $deal->stage_changed_at = now();
            }
        });
    }
    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
    public function documents()
    {
        return $this->hasMany(DealDocument::class);
    }
    public function generatedDocuments()
    {
        return $this->hasMany(GeneratedDocument::class);
    }
    public function buyerMatches()
    {
        return $this->hasMany(DealBuyerMatch::class);
    }
    public function activities()
    {
        return $this->hasMany(Activity::class);
    }
    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
    public function checklistItems()
    {
        return $this->hasMany(TransactionChecklist::class)->orderBy(\App\Support\Constants::ENUM_SORT_ORDER);
    }
    public function offers()
    {
        return $this->hasMany(DealOffer::class);
    }
    public function getDueDiligenceDaysRemainingAttribute(): ?int
    {
        if ($this->due_diligence_end_date) {
            return (int) now()->startOfDay()->diffInDays($this->due_diligence_end_date, false);
        }
        return null;
    }
    public function getIsDueDiligenceUrgentAttribute(): bool
    {
        $days = $this->due_diligence_days_remaining;
        return $days !== null && $days <= 2 && $days >= 0;
    }
}
