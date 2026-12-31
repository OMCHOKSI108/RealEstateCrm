<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_checklists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->onDelete('cascade');
            $table->foreignId('deal_id')->constrained(\App\Support\Constants::ENUM_DEALS)->onDelete('cascade');
            $table->string(\App\Support\Constants::ENUM_ITEM_KEY, 50);
            $table->string(\App\Support\Constants::ENUM_LABEL, 255);
            $table->string(\App\Support\Constants::ENUM_STATUS, 30)->default(\App\Support\Constants::ENUM_PENDING);
            $table->date('deadline')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->text(\App\Support\Constants::ENUM_NOTES)->nullable();
            $table->integer(\App\Support\Constants::ENUM_SORT_ORDER)->default(0);
            $table->timestamps();
            $table->index(['tenant_id', 'deal_id']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('transaction_checklists');
    }
};
