<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('price_reports', function (Blueprint $table) {
            $table->json('amenities')->nullable()->after('diesel_price');
            $table->string('service_quality')->nullable()->after('amenities');
            $table->unsignedSmallInteger('queue_time_minutes')->nullable()->after('service_quality');
        });
    }

    public function down(): void
    {
        Schema::table('price_reports', function (Blueprint $table) {
            $table->dropColumn(['amenities', 'service_quality', 'queue_time_minutes']);
        });
    }
};
