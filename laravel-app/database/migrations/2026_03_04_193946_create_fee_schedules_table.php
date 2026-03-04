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
        Schema::create('fee_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tuition_rate_id')->constrained('tuition_rates')->cascadeOnDelete();
            $table->integer('credit_hour')->unsigned(); // 1 - 12
            $table->string('type'); // base, multiplier, fixed
            $table->decimal('value', 10, 2);
            $table->foreignId('tuition_note_id')->nullable()->constrained('tuition_notes')->nullOnDelete();
            $table->timestamps();

            $table->unique(['tuition_rate_id', 'credit_hour']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_schedules');
    }
};
