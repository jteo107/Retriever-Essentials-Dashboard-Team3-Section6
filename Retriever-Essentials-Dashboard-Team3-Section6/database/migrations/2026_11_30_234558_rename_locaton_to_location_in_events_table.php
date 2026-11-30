<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The events table's location column was first created with a typo ("locaton"). The
     * create_events_table migration has since been corrected, but databases built before that fix
     * still have the old name. Rename it there; databases built from the corrected migration
     * already have "location" and are left alone.
     */
    public function up(): void
    {
        if (Schema::hasColumn('events', 'locaton') && ! Schema::hasColumn('events', 'location')) {
            Schema::table('events', function (Blueprint $table) {
                $table->renameColumn('locaton', 'location');
            });
        }
    }

    /**
     * Nothing to undo: "location" is the correct name, which the corrected create_events_table
     * migration also uses.
     */
    public function down(): void
    {
        //
    }
};
