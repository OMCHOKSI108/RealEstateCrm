<?php

// ─── Create DNC table ───
\Illuminate\Support\Facades\Schema::create('do_not_contact_list', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('phone', 20)->nullable();
    $table->string(\App\Support\Constants::ENUM_EMAIL)->nullable();
    $table->string('reason')->nullable();
    $table->foreignId('added_by')->nullable()->constrained('users')->nullOnDelete();
    $table->timestamp('added_at')->useCurrent();
    $table->timestamps();
    $table->index(['tenant_id', 'phone']);
    $table->index(['tenant_id', \App\Support\Constants::ENUM_EMAIL]);
});
