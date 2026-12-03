<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('branding_name')->nullable();
            $table->string('theme_color', 7)->nullable();
        });

        DB::table('tenants')
            ->whereNotIn('name', ['RRRGroupCRM', 'RRRCRM', 'InsulaCRM', config('app.name')])
            ->update(['branding_name' => DB::raw('name')]);
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropColumn(['branding_name', 'theme_color']);
        });
    }
};
