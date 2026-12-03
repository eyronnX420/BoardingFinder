<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->decimal('lat', 10, 7)->nullable()->default(null)->change();
            $table->decimal('lng', 10, 7)->nullable()->default(null)->change();
        });

        // The previous app version used these fixed coordinates when an admin
        // did not enter a pin. Clear those placeholder pins rather than show
        // several unrelated boarding houses at one inaccurate map location.
        DB::table('listings')
            ->where('lat', 14.17)
            ->where('lng', 121.26)
            ->update(['lat' => null, 'lng' => null]);
    }

    public function down(): void
    {
        // Keep nullable coordinates on rollback so records without a verified map pin
        // are not assigned an inaccurate default location.
    }
};
