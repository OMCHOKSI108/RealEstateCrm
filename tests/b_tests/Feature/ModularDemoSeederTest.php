<?php

namespace Tests\Feature;

use App\Models\Deal;
use App\Models\Lead;
use App\Models\Property;
use App\Models\Showing;
use Database\Seeders\DemoDataSeeder;
use Database\Seeders\DemoDateDistributionSeeder;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ModularDemoSeederTest extends TestCase
{
    public static function businessModes(): array
    {
        return [['wholesale'], ['realestate']];
    }

    #[DataProvider('businessModes')]
    public function test_demo_modules_keep_records_and_relationships_intact(string $mode): void
    {
        $this->travelTo(\Carbon\Carbon::parse('2026-01-31 12:00:00'));
        $this->actingAsAdmin(['business_mode' => $mode]);
        app(DemoDataSeeder::class)->run($this->tenant->id);
        $this->assertGreaterThan(0, Lead::count());
        $this->assertGreaterThan(0, Deal::count());
        $this->assertSame(0, Lead::where('created_at', '>', now())->count());
        $this->assertSame(0, Property::whereDoesntHave('lead')->count());
        $this->assertSame(0, Deal::whereDoesntHave('lead')->count());
        if ($mode === 'realestate') {
            $this->assertGreaterThan(0, Showing::count());
        } else {
            $this->assertSame(0, Showing::count());
        }
        app(DemoDateDistributionSeeder::class)->run();
        $this->assertSame(0, \Illuminate\Support\Facades\DB::table('properties')
            ->join('leads', 'properties.lead_id', '=', 'leads.id')
            ->whereColumn('properties.created_at', '!=', 'leads.created_at')->count());
        $this->assertSame(0, Deal::whereDoesntHave('lead')->count());
    }
}
