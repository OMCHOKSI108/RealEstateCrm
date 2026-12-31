<?php

// ─── Create audit_log table ───
\Illuminate\Support\Facades\Schema::create('audit_log', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string(\App\Support\Constants::ENUM_ACTION);
    $table->string('model_type')->nullable();
    $table->unsignedBigInteger('model_id')->nullable();
    $table->json('old_values')->nullable();
    $table->json('new_values')->nullable();
    $table->timestamps();
    $table->index(['tenant_id', 'created_at']);
});
