<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('student_orgs', function (Blueprint $table) {
            $table->decimal('remaining_budget', 12, 2)->nullable();
            $table->decimal('spent', 12, 2)->nullable();
            $table->decimal('budget', 12, 2)->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('student_orgs', function (Blueprint $table) {
            $table->dropColumn('budget');
            $table->dropColumn('remaining_budget');
            $table->dropColumn('spent');
        });
    }
};
