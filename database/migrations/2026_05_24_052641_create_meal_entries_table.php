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
        Schema::create('meal_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('meal_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->decimal('breakfast', 4, 2)->default(0);
            $table->decimal('lunch', 4, 2)->default(0);
            $table->decimal('dinner', 4, 2)->default(0);
            $table->decimal('guest_breakfast', 4, 2)->default(0);
            $table->decimal('guest_lunch', 4, 2)->default(0);
            $table->decimal('guest_dinner', 4, 2)->default(0);
            $table->timestamps();

            $table->unique(['meal_id', 'member_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meal_entries');
    }
};
