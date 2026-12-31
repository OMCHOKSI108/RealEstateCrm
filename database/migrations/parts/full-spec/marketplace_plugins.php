<?php

// ─── Create marketplace_plugins table ───
\Illuminate\Support\Facades\Schema::create('marketplace_plugins', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->string('slug')->unique();
    $table->string('author');
    $table->text('description')->nullable();
    $table->string('category', 50);
    $table->string('version', 20)->default('1.0.0');
    $table->string('download_url')->nullable();
    $table->boolean('is_featured')->default(\false);
    $table->timestamps();
});
