<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('reviews', 'user_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                // Nullable so the sample reviews from the seeder (no account) still work.
                $table->unsignedBigInteger('user_id')->nullable()->index();
                // One review per renter per listing (NULLs are allowed more than once).
                $table->unique(['listing_id', 'user_id']);
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('reviews', 'user_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique(['listing_id', 'user_id']);
                $table->dropColumn('user_id');
            });
        }
    }
};
