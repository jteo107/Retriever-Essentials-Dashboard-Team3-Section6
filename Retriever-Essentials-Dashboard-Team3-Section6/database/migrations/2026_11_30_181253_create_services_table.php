<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Each row is a service with how many students it served and what it cost to operate,
     * e.g. "Food Pantry: 412 students served, $3,250 operating cost".
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string('service_id')->unique();
            $table->string('name');
            $table->string('category');
            $table->unsignedInteger('students_served');
            $table->decimal('operating_cost', 10, 2);
            $table->text('notes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
