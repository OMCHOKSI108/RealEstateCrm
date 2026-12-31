<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Faker\Factory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class IndianCrmDemoSeeder extends Seeder
{
    public const ADMIN_EMAIL = 'admin@bharat-demo.test';
    public const PASSWORD = 'BharatDemo@2026!';
    public const SLUG = 'bharat-realty-india-demo';
    public function run(): void
    {
        if (auth()->check()) {
            throw new \RuntimeException('Run IndianCrmDemoSeeder from Artisan, outside an authenticated web request.');
        }
        $existing = Tenant::where('slug', self::SLUG)->first();
        if ($existing) {
            if (($existing->custom_options['indian_demo_version'] ?? null) === 1) {
                $this->command?->info('Indian demo already exists. Existing records and passwords were not changed.');
                return;
            }
            throw new \RuntimeException('The demo workspace slug is already in use. Nothing was overwritten.');
        }
        if (User::where(\App\Support\Constants::ENUM_EMAIL, self::ADMIN_EMAIL)->exists()) {
            throw new \RuntimeException('The demo administrator email is already in use. Nothing was overwritten.');
        }
        $this->call(BaseSeeder::class);
        $faker = Factory::create('en_IN');
        $faker->seed(20261204);
        DB::transaction(function () use ($faker) {
            $tenant = Tenant::create([
                'name' => 'Bharat Realty',
                'branding_name' => 'Bharat Realty',
                'slug' => self::SLUG,
                \App\Support\Constants::ENUM_EMAIL => self::ADMIN_EMAIL,
                \App\Support\Constants::ENUM_STATUS => \App\Support\Constants::ENUM_ACTIVE,
                'business_mode' => \App\Support\Constants::ENUM_REALESTATE,
                'timezone' => 'Asia/Kolkata',
                'currency' => 'INR',
                'country' => 'IN',
                'date_format' => 'd/m/Y',
                'measurement_system' => \App\Support\Constants::ENUM_IMPERIAL,
                'locale' => 'en',
                'theme_color' => '#746A52',
                'distribution_method' => \App\Support\Constants::ENUM_ROUND_ROBIN,
                'claim_window_minutes' => 5,
                'timezone_restriction_enabled' => false,
                'custom_options' => ['demo_data_loaded' => true, 'indian_demo_version' => 1, 'workspace_profile_completed' => true, 'workspace_setup_completed' => true, 'lead_source' => ['magicbricks' => 'Magicbricks', '99acres' => '99acres', 'housing_com' => 'Housing.com', 'walk_in' => 'Walk-in enquiry']],
                // Sample records never enable public inventory, AI calls or API access.
                'buyer_portal_enabled' => false,
                'api_enabled' => false,
                'ai_enabled' => false,
                'notification_preferences' => [\App\Support\Constants::ENUM_TEAM_MEMBER_INVITED => false, 'sequence_email' => false],
            ]);
            $roles = Role::whereIn('name', [\App\Support\Constants::ENUM_ADMIN, \App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT, \App\Support\Constants::ENUM_AGENT])->pluck('id', 'name');
            $password = Hash::make(self::PASSWORD);
            $users = collect();
            $avatars = [];
            for ($i = 0; $i < 200; $i++) {
                $avatars[$i] = IndianDemoFixtures::avatar($i);
                [$first, $last] = IndianDemoFixtures::name($i);
                $role = $i === 0 ? \App\Support\Constants::ENUM_ADMIN : [\App\Support\Constants::ENUM_LISTING_AGENT, \App\Support\Constants::ENUM_BUYERS_AGENT, \App\Support\Constants::ENUM_AGENT][$i % 3];
                $name = $i === 0 ? 'Om Choksi' : "{$first} {$last}";
                $email = $i === 0 ? self::ADMIN_EMAIL : sprintf('user%03d@bharat-demo.test', $i);
                $user = User::create(['tenant_id' => $tenant->id, 'role_id' => $roles[$role], 'name' => $name, \App\Support\Constants::ENUM_EMAIL => $email, 'password' => $password, 'avatar_path' => $avatars[$i], 'is_active' => true, 'onboarding_completed' => true, 'theme' => 'light', 'email_from_name' => $name, 'email_reply_to' => $email, 'email_mode' => \App\Support\Constants::ENUM_SHARED, 'calendar_feed_token' => Str::random(64), 'notification_delivery' => \App\Support\Constants::ENUM_INSTANT, 'dashboard_widgets' => [\App\Support\Constants::ENUM_KPI_CARDS, \App\Support\Constants::ENUM_CHARTS_ROW, \App\Support\Constants::ENUM_PIPELINE_RECENT_TASKS, \App\Support\Constants::ENUM_GOALS, \App\Support\Constants::ENUM_ROI_BOTTLENECK, \App\Support\Constants::ENUM_TEAM_LEADERBOARD]]);
                $user->forceFill(['email_verified_at' => now()->subDays(60)])->save();
                $users->push($user);
            }
            (new IndianDemoRecords($faker, $tenant, $users, $avatars))->seed();
        });
        $this->command?->info('Created Bharat Realty: 200 users, 400 contacts, 200 properties, 200 deals, 200 buyers, 800 tasks, 800 activities and 100 showings.');
        $this->command?->info('Demo administrator: ' . self::ADMIN_EMAIL . ' | Password: ' . self::PASSWORD);
    }
}
