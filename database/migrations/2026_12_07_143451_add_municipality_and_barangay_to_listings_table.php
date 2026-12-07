<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addMunicipality = ! Schema::hasColumn('listings', 'municipality');
        $addBarangay = ! Schema::hasColumn('listings', 'barangay');

        if ($addMunicipality || $addBarangay) {
            Schema::table('listings', function (Blueprint $table) use ($addMunicipality, $addBarangay) {
                if ($addMunicipality) $table->string('municipality')->nullable()->index()->after('location');
                if ($addBarangay) $table->string('barangay')->nullable()->index()->after('municipality');
            });
        }
    }

    public function down(): void
    {
        // These columns may be present in databases that were migrated before this file was added.
        // Keep them to avoid dropping data used by the current listing filters.
    }
};
