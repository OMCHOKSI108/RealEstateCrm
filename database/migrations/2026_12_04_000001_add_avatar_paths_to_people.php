<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', \App\Support\Constants::ENUM_LEADS, \App\Support\Constants::ENUM_BUYERS] as $table) {
            Schema::table($table, fn(Blueprint $schema) => $schema->string('avatar_path')->nullable());
        }
    }
    public function down(): void
    {
        foreach (['users', \App\Support\Constants::ENUM_LEADS, \App\Support\Constants::ENUM_BUYERS] as $table) {
            Schema::table($table, fn(Blueprint $schema) => $schema->dropColumn('avatar_path'));
        }
    }
};
