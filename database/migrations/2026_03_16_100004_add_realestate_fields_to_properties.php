<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table(\App\Support\Constants::ENUM_PROPERTIES, function (Blueprint $table) {
            $table->decimal(\App\Support\Constants::ENUM_LIST_PRICE, 12, 2)->nullable()->after('asking_price');
            $table->string('listing_status', 30)->nullable()->after(\App\Support\Constants::ENUM_LIST_PRICE);
            $table->date('listed_at')->nullable()->after('listing_status');
            $table->date('sold_at')->nullable()->after('listed_at');
            $table->decimal('sold_price', 12, 2)->nullable()->after('sold_at');
        });
    }
    public function down(): void
    {
        Schema::table(\App\Support\Constants::ENUM_PROPERTIES, function (Blueprint $table) {
            $table->dropColumn([\App\Support\Constants::ENUM_LIST_PRICE, 'listing_status', 'listed_at', 'sold_at', 'sold_price']);
        });
    }
};
