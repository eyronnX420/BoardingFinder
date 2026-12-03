<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location')->index();
            $table->string('address');
            $table->unsignedInteger('price');
            $table->string('room_type');
            $table->unsignedInteger('slots')->default(0);
            $table->decimal('rating', 2, 1)->default(0);
            $table->json('amenities')->nullable();
            $table->json('inclusions')->nullable();
            $table->json('rules')->nullable();
            $table->text('description');
            $table->string('owner_name');
            $table->string('owner_phone');
            $table->string('owner_email')->nullable();
            $table->decimal('lat', 10, 7)->default(14.17);
            $table->decimal('lng', 10, 7)->default(121.26);
            $table->timestamps();
        });

        Schema::create('listing_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            $table->timestamps();
        });

        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
        Schema::dropIfExists('listing_images');
        Schema::dropIfExists('listings');
    }
};
