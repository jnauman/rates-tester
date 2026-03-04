<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('college', function (Blueprint $table) {
            $table->id();
            $table->string('Academic_Unit_Name', 50)->nullable();
            $table->string('Academic_Unit_ID', 50)->nullable()->unique();
            $table->string('Abbreviation', 50)->nullable();
        });

        Schema::create('academic_level', function (Blueprint $table) {
            $table->id();
            $table->string('Academic_Level', 50)->nullable();
            $table->string('Description', 50)->nullable();
            $table->string('Academic_Level_ID', 50)->nullable()->unique();
        });

        Schema::create('academic_period', function (Blueprint $table) {
            $table->id();
            $table->string('Academic_Period', 250)->nullable();
            $table->string('Name', 250)->nullable();
            $table->string('Academic_Period_ID', 250)->nullable()->unique();
            $table->date('Start_Date')->nullable();
        });

        Schema::create('program_of_study', function (Blueprint $table) {
            $table->id();
            $table->string('Program_of_Study', 150)->nullable();
            $table->string('Program_Name', 150)->nullable();
            $table->string('Program_of_Study_ID', 100)->nullable()->unique();
            $table->string('Owning_Academic_Unit_ID', 50)->nullable();
            $table->string('College_ID', 100)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_of_study');
        Schema::dropIfExists('academic_period');
        Schema::dropIfExists('academic_level');
        Schema::dropIfExists('college');
    }
};
