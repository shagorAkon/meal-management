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
        Schema::table('meals', function (Blueprint $table) {
            $table->index('date');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->index('expense_date');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->index('payment_date');
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->index('created_at');
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('meals', function (Blueprint $table) {
            $table->dropIndex(['date']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex(['expense_date']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropIndex(['payment_date']);
        });

        Schema::table('notices', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });

        Schema::table('complaints', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
