<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create(\App\Support\Constants::ENUM_LEADS, function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone')->nullable();
            $table->string(\App\Support\Constants::ENUM_EMAIL)->nullable();
            $table->string('lead_source', 100)->default(\App\Support\Constants::ENUM_OTHER);
            $table->enum(\App\Support\Constants::ENUM_STATUS, [\App\Support\Constants::ENUM_NEW, \App\Support\Constants::ENUM_PROSPECTING, \App\Support\Constants::ENUM_CONTACTING, \App\Support\Constants::ENUM_ENGAGING, \App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_NEGOTIATING, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED, \App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST, \App\Support\Constants::ENUM_DEAD])->default(\App\Support\Constants::ENUM_NEW);
            $table->enum('temperature', [\App\Support\Constants::ENUM_HOT, \App\Support\Constants::ENUM_WARM, \App\Support\Constants::ENUM_COLD])->default(\App\Support\Constants::ENUM_COLD);
            $table->text(\App\Support\Constants::ENUM_NOTES)->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists(\App\Support\Constants::ENUM_LEADS);
    }
};
