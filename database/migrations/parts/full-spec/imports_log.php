<?php

// ─── Create imports_log table ───
\Illuminate\Support\Facades\Schema::create('imports_log', function (\Illuminate\Database\Schema\Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->foreignId('list_id')->nullable()->constrained()->nullOnDelete();
    $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
    $table->string('filename');
    $table->enum(\App\Support\Constants::ENUM_STATUS, [\App\Support\Constants::ENUM_PENDING, \App\Support\Constants::ENUM_PROCESSING, \App\Support\Constants::ENUM_COMPLETED, \App\Support\Constants::ENUM_FAILED])->default(\App\Support\Constants::ENUM_PENDING);
    $table->integer('total_rows')->default(0);
    $table->integer('imported_rows')->default(0);
    $table->integer('skipped_rows')->default(0);
    $table->integer('duplicate_rows')->default(0);
    $table->text('error_message')->nullable();
    $table->timestamps();
});
