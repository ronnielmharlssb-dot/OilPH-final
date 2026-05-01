<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('stations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('brand');
            $table->string('address');
            $table->string('city');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('regular_price', 6, 2)->nullable();
            $table->decimal('premium_price', 6, 2)->nullable();
            $table->decimal('diesel_price', 6, 2)->nullable();
            $table->json('amenities')->nullable();
            $table->decimal('rating', 3, 1)->default(4.0);
            $table->boolean('open_24_hours')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('price_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->string('fuel_type');
            $table->decimal('price', 6, 2);
            $table->timestamp('recorded_at');
        });

        Schema::create('price_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('station_id')->constrained()->cascadeOnDelete();
            $table->string('reporter_name');
            $table->decimal('regular_price', 6, 2)->nullable();
            $table->decimal('premium_price', 6, 2)->nullable();
            $table->decimal('diesel_price', 6, 2)->nullable();
            $table->text('comment')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_reports');
        Schema::dropIfExists('price_histories');
        Schema::dropIfExists('stations');
    }
};
