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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('payment_details');
            $table->text('snap_redirect_url')->nullable()->after('snap_token');
            $table->string('transaction_id')->nullable()->after('snap_redirect_url');
            $table->string('payment_type', 50)->nullable()->after('transaction_id');
            $table->string('fraud_status', 20)->nullable()->after('payment_type');
            $table->timestamp('expires_at')->nullable()->after('fraud_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'snap_token',
                'snap_redirect_url',
                'transaction_id',
                'payment_type',
                'fraud_status',
                'expires_at',
            ]);
        });
    }
};
