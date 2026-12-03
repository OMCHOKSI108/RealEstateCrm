<?php

namespace Tests\Feature;

use App\Helpers\TenantFormatHelper;
use App\Models\Tenant;
use App\Models\User;
use Database\Seeders\IndianCrmDemoSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IndianCrmDemoSeederTest extends TestCase
{
    public function test_indian_demo_is_complete_scoped_and_repeatable(): void
    {
        Storage::fake('public');
        $existing = $this->createTenantWithAdmin([], ['email' => 'existing@example.com']);
        $this->seed(IndianCrmDemoSeeder::class);
        $tenant = Tenant::where('slug', IndianCrmDemoSeeder::SLUG)->firstOrFail();

        foreach (['users' => 200, 'leads' => 400, 'properties' => 200, 'deals' => 200, 'buyers' => 200,
            'tasks' => 800, 'activities' => 800, 'showings' => 100] as $table => $count) {
            $this->assertSame($count, DB::table($table)->where('tenant_id', $tenant->id)->count(), $table);
        }
        $this->assertSame('INR', $tenant->currency);
        $this->assertSame('IN', $tenant->country);
        $this->assertSame('Asia/Kolkata', $tenant->timezone);
        $admin = User::where('email', IndianCrmDemoSeeder::ADMIN_EMAIL)->firstOrFail();
        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->needsWorkspaceSetup());
        $this->assertTrue(Hash::check(IndianCrmDemoSeeder::PASSWORD, $admin->password));
        $this->assertDatabaseHas('users', ['id' => $existing->id, 'email' => 'existing@example.com']);
        foreach (DB::table('users')->where('tenant_id', $tenant->id)->get() as $user) {
            $this->assertNotEmpty($user->name);
            $this->assertNotEmpty($user->email);
            Storage::disk('public')->assertExists($user->avatar_path);
        }
        foreach (['first_name', 'last_name', 'phone', 'email', 'avatar_path', 'timezone', 'notes'] as $column) {
            $this->assertSame(0, DB::table('leads')->where('tenant_id', $tenant->id)->whereNull($column)->count(), $column);
        }
        foreach (DB::table('deals')->where('tenant_id', $tenant->id)->get() as $deal) {
            $this->assertGreaterThanOrEqual($deal->due_diligence_end_date, $deal->closing_date);
            $this->assertSame((float) intdiv((int) $deal->contract_price, 50), (float) $deal->total_commission);
        }
        $this->seed(IndianCrmDemoSeeder::class);
        $this->assertSame(200, User::where('tenant_id', $tenant->id)->count());
        $this->assertSame(400, DB::table('leads')->where('tenant_id', $tenant->id)->count());
    }

    public function test_rupees_use_indian_digit_grouping_and_keep_paise(): void
    {
        TenantFormatHelper::setTenant(new Tenant(['currency' => 'INR', 'country' => 'IN']));
        try {
            $this->assertSame('₹12,34,567.89', TenantFormatHelper::currency(1234567.89));
            $this->assertSame('₹1,00,00,000', TenantFormatHelper::currency(10000000, 0));
            $this->assertSame('₹-1,234.50', TenantFormatHelper::currency(-1234.5));
            $this->assertSame('₹0.00', TenantFormatHelper::currency(null));
            $this->assertSame('₹0.01', TenantFormatHelper::currency(0.01));
        } finally {
            TenantFormatHelper::forgetTenant();
        }
    }
}
