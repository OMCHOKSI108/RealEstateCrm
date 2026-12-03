<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Buyer;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Showing;
use App\Models\Task;
use App\Models\Tenant;
use App\Services\BusinessModeService;
use Faker\Generator;
use Illuminate\Support\Collection;

class IndianDemoRecords
{
    public function __construct(private Generator $faker, private Tenant $tenant, private Collection $users, private array $avatars) {}

    public function seed(): void
    {
        $stages = array_keys(BusinessModeService::REALESTATE_STAGES);
        $statuses = array_keys(BusinessModeService::REALESTATE_LEAD_STATUSES);
        for ($i = 0; $i < 400; $i++) {
            $owner = $this->users[$i % 200];
            [$first, $last] = IndianDemoFixtures::name(($i + 83) % 200);
            [$city, $state, $pin, $area, $lat, $lng] = IndianDemoFixtures::CITIES[$i % 10];
            $created = now()->subDays($this->faker->numberBetween(45, 180));
            $lead = Lead::create([
                'tenant_id' => $this->tenant->id, 'agent_id' => $owner->id,
                'first_name' => $first, 'last_name' => $last,
                'avatar_path' => $this->avatars[($i + 83) % 200],
                'email' => sprintf('client%03d@bharat-demo.test', $i + 1),
                'phone' => sprintf('+9100000%05d', $i + 1),
                'lead_source' => ['referral', 'website', 'social_media', 'magicbricks', '99acres', 'housing_com', 'walk_in', 'other'][$i % 8],
                'status' => $statuses[$i % count($statuses)], 'contact_type' => $i % 2 ? 'seller' : 'buyer',
                'temperature' => ['hot', 'warm', 'cold'][$i % 3],
                'motivation_score' => $this->faker->numberBetween(20, 95), 'do_not_contact' => true,
                'timezone' => 'Asia/Kolkata', 'latitude' => $lat, 'longitude' => $lng,
                'notes' => "Fictional demo client seeking a 2–4 BHK home in $area, $city. Budget and site visit discussed; prefers evening appointments. Do not contact.",
                'custom_fields' => ['preferred_city' => $city, 'preferred_locality' => $area,
                    'budget_inr' => $this->faker->numberBetween(45, 250) * 100000,
                    'purchase_purpose' => $i % 2 ? 'Investment' : 'Self use', 'demo_data' => true],
                'created_at' => $created, 'updated_at' => now()->subDays($i % 20),
            ]);
            if ($i < 200) {
                $price = $this->faker->numberBetween(45, 450) * 100000;
                $property = Property::create([
                    'tenant_id' => $this->tenant->id, 'lead_id' => $lead->id,
                    'address' => sprintf('Villa %d, %s Residency, %s Road', 101 + $i, $last, $area),
                    'city' => $city, 'state' => $state, 'zip_code' => $pin, 'latitude' => $lat, 'longitude' => $lng,
                    'property_type' => 'single_family', 'bedrooms' => 2 + $i % 3, 'bathrooms' => 2 + $i % 2,
                    'square_footage' => $this->faker->numberBetween(1000, 3600),
                    'lot_size' => 0.05 + ($i % 10) / 100, 'year_built' => 2010 + $i % 16,
                    'estimated_value' => $price, 'repair_estimate' => 150000 + $i * 1000,
                    'after_repair_value' => $price + 500000, 'asking_price' => $price + 200000,
                    'our_offer' => $price - 100000, 'maximum_allowable_offer' => (int) ($price * 0.7) - 150000 - $i * 1000,
                    'condition' => ['excellent', 'good', 'fair'][$i % 3], 'distress_markers' => [],
                    'list_price' => $price, 'listing_status' => 'active', 'listed_at' => $created->copy()->addDays(5),
                    'notes' => "Sample $city home: lift, covered parking, power backup, municipal water and access to metro/main roads. Values in INR; floor area in sq ft.",
                    'created_at' => $created, 'updated_at' => now(),
                ]);
                $stage = $stages[$i % count($stages)];
                $closed = in_array($stage, ['closed_won', 'closed_lost'], true);
                $closing = $closed ? now()->subDays($i % 30) : now()->addDays(15 + $i % 45);
                if ($closing->lessThan($created->copy()->addDays(30))) {
                    $closing = $created->copy()->addDays(30);
                }
                $deal = Deal::create([
                    'tenant_id' => $this->tenant->id, 'lead_id' => $lead->id, 'agent_id' => $owner->id,
                    'title' => "$first $last — $area, $city", 'stage' => $stage,
                    'contract_price' => $price, 'assignment_fee' => 0, 'earnest_money' => intdiv($price, 20),
                    'inspection_period_days' => 14, 'contract_date' => $created->copy()->addDays(10),
                    'due_diligence_end_date' => $created->copy()->addDays(24), 'closing_date' => $closing,
                    'stage_changed_at' => $closed ? $closing : now()->subDays($i % 14),
                    'listing_commission_pct' => 1, 'buyer_commission_pct' => 1, 'total_commission' => intdiv($price, 50),
                    'brokerage_split_pct' => 80, 'mls_number' => sprintf('BR-IN-%05d', $i + 1),
                    'listing_date' => $created->copy()->addDays(5),
                    'days_on_market' => (int) $created->copy()->addDays(5)->diffInDays($closed ? $closing : now()),
                    'notes' => "Demo $city transaction. Negotiated price in INR; bank finance, society documents and title due diligence to be reviewed.",
                    'created_at' => $created, 'updated_at' => $closed ? $closing : now(),
                ]);
                if ($closed) {
                    $lead->update(['status' => $stage]);
                    $property->update(['listing_status' => $stage === 'closed_won' ? 'sold' : 'withdrawn',
                        'sold_at' => $stage === 'closed_won' ? $closing : null, 'sold_price' => $stage === 'closed_won' ? $price : null]);
                }
                $this->buyer($i, $first, $last, $city, $state, $pin, $price);
                if ($i % 2 === 0) {
                    Showing::create([
                        'tenant_id' => $this->tenant->id, 'deal_id' => $deal->id, 'property_id' => $property->id,
                        'lead_id' => $lead->id, 'agent_id' => $owner->id,
                        'showing_date' => $closed ? $closing->copy()->subDays(7) : now()->addDays(1 + $i % 14),
                        'showing_time' => ['10:00:00', '16:30:00', '18:00:00'][$i % 3], 'duration_minutes' => 45,
                        'status' => $closed ? 'completed' : 'scheduled',
                        'feedback' => $closed ? 'Sample completed site visit; locality and parking reviewed.' : null,
                        'listing_agent_name' => $owner->name, 'listing_agent_phone' => '+910000000000',
                        'notes' => "Demo site visit in $area; confirm parking access and society entry.",
                    ]);
                }
            }
            foreach (['Review buyer requirements and budget', 'Schedule property site visit'] as $n => $title) {
                Task::create(['tenant_id' => $this->tenant->id, 'lead_id' => $lead->id, 'agent_id' => $owner->id,
                    'title' => "$title — $first $last, $city", 'due_date' => now()->addDays(($i + $n) % 21 - 4),
                    'is_completed' => $i % 4 === 0]);
                Activity::create(['tenant_id' => $this->tenant->id, 'lead_id' => $lead->id, 'agent_id' => $owner->id,
                    'type' => $n === 0 ? 'note' : 'meeting', 'subject' => "$title — $area",
                    'body' => "Fictional CRM history: discussed locality, carpet area, parking and financing preferences for a property in $city. No actual outreach was sent.",
                    'logged_at' => now()->subDays(1 + $i % 30)]);
            }
        }
    }

    private function buyer(int $i, string $first, string $last, string $city, string $state, string $pin, int $price): void
    {
        Buyer::create([
            'tenant_id' => $this->tenant->id, 'first_name' => $first, 'last_name' => $last,
            'avatar_path' => $this->avatars[($i + 83) % 200], 'company' => "$last Family Investments",
            'phone' => sprintf('+9100000%05d', $i + 1), 'email' => sprintf('buyer%03d@bharat-demo.test', $i + 1),
            'max_purchase_price' => $price + 1000000, 'preferred_property_types' => ['single_family', 'multi_family'],
            'preferred_zip_codes' => [$pin], 'preferred_states' => [$state], 'asset_classes' => ['residential'],
            'total_deals_closed' => 0, 'pof_verified' => false, 'buyer_score' => 25 + $i % 65,
            'total_purchases' => 0, 'avg_close_days' => 0,
            'notes' => "Fictional $city client seeking an Indian residential property. Budget shown in INR. No funds have been verified; no actual purchase has taken place.",
        ]);
    }
}
