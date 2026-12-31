<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
return new class extends \Illuminate\Database\Migrations\Migration
{
    public function up(): void
    {
        require __DIR__ . '/parts/full-spec/leads.php';
        require __DIR__ . '/parts/full-spec/operation-2.php';
        require __DIR__ . '/parts/full-spec/properties.php';
        require __DIR__ . '/parts/full-spec/operation-4.php';
        require __DIR__ . '/parts/full-spec/deals.php';
        require __DIR__ . '/parts/full-spec/operation-6.php';
        require __DIR__ . '/parts/full-spec/tenants.php';
        require __DIR__ . '/parts/full-spec/do_not_contact_list.php';
        require __DIR__ . '/parts/full-spec/lists.php';
        require __DIR__ . '/parts/full-spec/list_leads.php';
        require __DIR__ . '/parts/full-spec/imports_log.php';
        require __DIR__ . '/parts/full-spec/lead_claims.php';
        require __DIR__ . '/parts/full-spec/buyers.php';
        require __DIR__ . '/parts/full-spec/deal_buyer_matches.php';
        require __DIR__ . '/parts/full-spec/sequences.php';
        require __DIR__ . '/parts/full-spec/sequence_steps.php';
        require __DIR__ . '/parts/full-spec/sequence_enrollments.php';
        require __DIR__ . '/parts/full-spec/audit_log.php';
        require __DIR__ . '/parts/full-spec/plugins.php';
        require __DIR__ . '/parts/full-spec/marketplace_plugins.php';
        require __DIR__ . '/parts/full-spec/lead_source_costs.php';
    }
    public function down(): void
    {
        \Illuminate\Support\Facades\Schema::dropIfExists('lead_source_costs');
        \Illuminate\Support\Facades\Schema::dropIfExists('marketplace_plugins');
        \Illuminate\Support\Facades\Schema::dropIfExists('plugins');
        \Illuminate\Support\Facades\Schema::dropIfExists('audit_log');
        \Illuminate\Support\Facades\Schema::dropIfExists('sequence_enrollments');
        \Illuminate\Support\Facades\Schema::dropIfExists('sequence_steps');
        \Illuminate\Support\Facades\Schema::dropIfExists('sequences');
        \Illuminate\Support\Facades\Schema::dropIfExists('deal_buyer_matches');
        \Illuminate\Support\Facades\Schema::dropIfExists(\App\Support\Constants::ENUM_BUYERS);
        \Illuminate\Support\Facades\Schema::dropIfExists('lead_claims');
        \Illuminate\Support\Facades\Schema::dropIfExists('imports_log');
        \Illuminate\Support\Facades\Schema::dropIfExists('list_leads');
        \Illuminate\Support\Facades\Schema::dropIfExists('lists');
        \Illuminate\Support\Facades\Schema::dropIfExists('do_not_contact_list');
        \Illuminate\Support\Facades\Schema::table('tenants', function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropColumn(['logo_path', 'timezone', 'currency', 'date_format', 'distribution_method', 'claim_window_minutes', 'round_robin_index', 'timezone_restriction_enabled']);
        });
        \Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_DEALS, function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropColumn(['earnest_money', 'inspection_period_days', 'due_diligence_end_date']);
        });
        \Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_PROPERTIES, function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropColumn(['square_footage', 'year_built', 'lot_size', 'maximum_allowable_offer', \App\Support\Constants::ENUM_CONDITION, 'distress_markers']);
        });
        \Illuminate\Support\Facades\Schema::table(\App\Support\Constants::ENUM_LEADS, function (\Illuminate\Database\Schema\Blueprint $table) {
            $table->dropColumn(['motivation_score', \App\Support\Constants::ENUM_DO_NOT_CONTACT, 'timezone']);
        });
    }
};
