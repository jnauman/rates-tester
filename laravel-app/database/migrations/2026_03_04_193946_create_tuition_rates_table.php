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
        Schema::create('tuition_rates', function (Blueprint $table) {
            $table->id();
            // Assuming academic_period.id is INT
            $table->integer('academic_period_id')->unsigned();
            // Assuming college.id is INT
            $table->integer('college_id')->unsigned();
            // Assuming program_of_study.Program_of_Study_ID is VARCHAR(100)
            $table->string('program_id', 100)->nullable();

            $table->string('academic_level');
            $table->string('residency_status');
            $table->timestamps();

            // We need to define indexes to avoid string length issues, though Laravel defaults are usually fine.
            $table->unique(
                ['academic_period_id', 'college_id', 'program_id', 'academic_level', 'residency_status'],
                'tuition_rates_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_rates');
    }
};
