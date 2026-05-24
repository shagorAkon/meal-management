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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('mess_id')->nullable()->constrained()->onDelete('set null');
            $table->string('phone')->nullable();
            $table->string('status')->default('active'); // active, inactive, pending
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropForeign(['mess_id']);
            $table->dropColumn(['role_id', 'mess_id', 'phone', 'status']);
            $table->dropSoftDeletes();
        });
    }
};
