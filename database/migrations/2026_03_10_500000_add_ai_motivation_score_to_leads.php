<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->integer('ai_motivation_score')->nullable()->after('motivation_score');
        });
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->dropColumn('ai_motivation_score');
        });
    }
};
