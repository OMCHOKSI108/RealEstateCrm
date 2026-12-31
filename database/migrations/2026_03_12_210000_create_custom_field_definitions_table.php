<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custom_field_definitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->string('entity_type', 50)->default(\App\Support\Constants::ENUM_LEAD);
            // lead, deal, buyer, property
            $table->string('name', 100);
            $table->string('slug', 100);
            $table->string('field_type', 30);
            // text, textarea, number, date, select, checkbox
            $table->json('options')->nullable();
            // for select fields: ["Option A", "Option B"]
            $table->boolean(\App\Support\Constants::VALIDATION_RULES['REQUIRED_1a77d416'])->default(false);
            $table->integer(\App\Support\Constants::ENUM_SORT_ORDER)->default(0);
            $table->timestamps();
            $table->unique(['tenant_id', 'entity_type', 'slug']);
        });
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->json('custom_fields')->nullable()->after(\App\Support\Constants::ENUM_NOTES);
        });
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->dropColumn('custom_fields');
        });
        Schema::dropIfExists('custom_field_definitions');
    }
};
