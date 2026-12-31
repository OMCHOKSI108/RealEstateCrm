<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create(\App\Support\Constants::ENUM_PROPERTIES, function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('lead_id')->constrained(\App\Support\Constants::ENUM_LEADS)->onDelete('cascade');
            $table->string('address');
            $table->string('city');
            $table->string('state');
            $table->string('zip_code');
            $table->enum('property_type', [\App\Support\Constants::ENUM_SINGLE_FAMILY, \App\Support\Constants::ENUM_MULTI_FAMILY, \App\Support\Constants::ENUM_COMMERCIAL, \App\Support\Constants::ENUM_LAND, \App\Support\Constants::ENUM_OTHER])->default(\App\Support\Constants::ENUM_SINGLE_FAMILY);
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->decimal('estimated_value', 12, 2)->nullable();
            $table->decimal('repair_estimate', 12, 2)->nullable();
            $table->decimal(\App\Support\Constants::ENUM_AFTER_REPAIR_VALUE, 12, 2)->nullable();
            $table->decimal('asking_price', 12, 2)->nullable();
            $table->decimal(\App\Support\Constants::ENUM_OUR_OFFER, 12, 2)->nullable();
            $table->text(\App\Support\Constants::ENUM_NOTES)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists(\App\Support\Constants::ENUM_PROPERTIES);
    }
};
