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
        Schema::create('dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('monthly_closing_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->decimal('total_meals', 8, 2);
            $table->decimal('total_cost', 10, 2);
            $table->decimal('total_deposit', 10, 2);
            $table->decimal('total_bazaar_paid', 10, 2);
            $table->decimal('balance', 10, 2); // Deposit + Bazaar - Cost
            $table->timestamps();

            $table->unique(['monthly_closing_id', 'member_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dues');
    }
};
