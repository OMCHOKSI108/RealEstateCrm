<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table(\App\Support\Constants::ENUM_DEALS, function (Blueprint $table) {
            $table->decimal('brokerage_split_pct', 5, 2)->nullable()->after('total_commission');
        });
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_DEALS, function (Blueprint $table) {
            $table->dropColumn('brokerage_split_pct');
        });
    }
};
