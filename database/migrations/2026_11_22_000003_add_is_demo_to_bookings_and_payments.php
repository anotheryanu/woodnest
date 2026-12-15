<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Additive only. Seeded demo bookings and their payments get a flag so
     * they can be hidden from guest-facing history without deleting rows or
     * rewriting any historical amount.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false)->after('status');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('is_demo')->default(false)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('is_demo');
        });
    }
};
