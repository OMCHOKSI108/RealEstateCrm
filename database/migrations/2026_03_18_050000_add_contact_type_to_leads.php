<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->string('contact_type', 30)->nullable()->after(\App\Support\Constants::ENUM_STATUS);
            $table->index(['tenant_id', 'contact_type']);
        });
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->dropIndex(['tenant_id', 'contact_type']);
            $table->dropColumn('contact_type');
        });
    }
};
