<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create(\App\Support\Constants::ENUM_DEALS, function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('lead_id')->constrained(\App\Support\Constants::ENUM_LEADS)->onDelete('cascade');
            $table->foreignId('agent_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->enum('stage', [\App\Support\Constants::ENUM_NEW_LEAD, \App\Support\Constants::ENUM_PROSPECTING, \App\Support\Constants::ENUM_CONTACTING, \App\Support\Constants::ENUM_ENGAGING, \App\Support\Constants::ENUM_CONTACTED, \App\Support\Constants::ENUM_OFFER_MADE, \App\Support\Constants::ENUM_OFFER_PRESENTED, \App\Support\Constants::ENUM_NEGOTIATING, \App\Support\Constants::ENUM_UNDER_CONTRACT, \App\Support\Constants::ENUM_DISPOSITIONS, \App\Support\Constants::ENUM_ASSIGNED, \App\Support\Constants::ENUM_CLOSING, \App\Support\Constants::ENUM_CLOSED_WON, \App\Support\Constants::ENUM_CLOSED_LOST])->default(\App\Support\Constants::ENUM_NEW_LEAD);
            $table->decimal('contract_price', 12, 2)->nullable();
            $table->decimal('assignment_fee', 12, 2)->nullable();
            $table->date('contract_date')->nullable();
            $table->date('closing_date')->nullable();
            $table->text(\App\Support\Constants::ENUM_NOTES)->nullable();
            $table->timestamps();
        });
        Schema::create('deal_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('deal_id')->constrained(\App\Support\Constants::ENUM_DEALS)->onDelete('cascade');
            $table->string('filename');
            $table->string('original_name');
            $table->string('mime_type');
            $table->integer('size');
            $table->string('path');
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('deal_documents');
        Schema::dropIfExists(\App\Support\Constants::ENUM_DEALS);
    }
};
