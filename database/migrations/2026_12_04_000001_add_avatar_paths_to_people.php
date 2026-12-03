<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'leads', 'buyers'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->string('avatar_path')->nullable());
        }
    }

    public function down(): void
    {
        foreach (['users', 'leads', 'buyers'] as $table) {
            Schema::table($table, fn (Blueprint $schema) => $schema->dropColumn('avatar_path'));
        }
    }
};
