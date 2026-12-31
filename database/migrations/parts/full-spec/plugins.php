<?php

// ─── Create plugins table ───
\Illuminate\Support\Facades\Schema::create('plugins', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->nullable()->constrained()->nullOnDelete();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('version', 20)->default('1.0.0');
    $table->string('author')->nullable();
    $table->text('description')->nullable();
    $table->boolean('is_active')->default(\false);
    $table->timestamp('installed_at')->nullable();
    $table->timestamps();
});
