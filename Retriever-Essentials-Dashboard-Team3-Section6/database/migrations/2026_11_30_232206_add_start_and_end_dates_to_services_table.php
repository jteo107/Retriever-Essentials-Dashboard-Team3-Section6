<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Optional start/end dates on a service, for reference: the period its numbers cover
     * (e.g. Aug 24 - Dec 18, 2026).
     */
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['start_date', 'end_date']);
        });
    }
};
