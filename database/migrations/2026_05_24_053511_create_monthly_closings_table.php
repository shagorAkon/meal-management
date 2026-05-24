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
        Schema::create('monthly_closings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mess_id')->constrained()->onDelete('cascade');
            $table->string('month'); // format Y-m (e.g. 2026-05)
            $table->decimal('total_meals', 10, 2);
            $table->decimal('total_expenses', 10, 2);
            $table->decimal('meal_rate', 8, 4);
            $table->foreignId('closed_by')->references('id')->on('users')->onDelete('cascade');
            $table->string('status')->default('closed');
            $table->timestamps();

            $table->unique(['mess_id', 'month']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_closings');
    }
};
