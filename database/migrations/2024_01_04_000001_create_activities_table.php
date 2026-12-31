<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('lead_id')->nullable()->constrained(\App\Support\Constants::ENUM_LEADS)->onDelete('cascade');
            $table->foreignId('agent_id')->constrained('users')->onDelete('cascade');
            $table->enum(\App\Support\Constants::ENUM_TYPE, [\App\Support\Constants::ENUM_CALL, \App\Support\Constants::ENUM_SMS, \App\Support\Constants::ENUM_EMAIL, \App\Support\Constants::ENUM_NOTE, \App\Support\Constants::ENUM_MEETING, \App\Support\Constants::ENUM_VOICEMAIL, \App\Support\Constants::ENUM_DIRECT_MAIL, \App\Support\Constants::ENUM_STAGE_CHANGE])->default(\App\Support\Constants::ENUM_NOTE);
            $table->string('subject')->nullable();
            $table->text('body')->nullable();
            $table->timestamp('logged_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
