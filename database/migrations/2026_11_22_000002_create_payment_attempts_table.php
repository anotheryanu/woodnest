<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Additive only: no existing row is modified. Every booking may own at
     * most one Payment, and every Payment may own many PaymentAttempts, each
     * with its own Midtrans order_id (a Midtrans order_id is single use).
     */
    public function up(): void
    {
        Schema::create('payment_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('payment_id')->constrained('payments')->cascadeOnDelete();
            $table->unsignedInteger('attempt_number');
            $table->string('order_id', 50)->unique();
            $table->string('status', 20)->default('pending');
            $table->unsignedBigInteger('gross_amount');
            $table->string('currency', 3)->default('IDR');
            $table->string('snap_token')->nullable();
            $table->text('snap_redirect_url')->nullable();
            $table->string('midtrans_transaction_id')->nullable();
            $table->string('payment_type', 50)->nullable();
            $table->string('fraud_status', 20)->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['payment_id', 'attempt_number']);
            $table->index(['payment_id', 'status']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->boolean('refund_required')->default(false)->after('fraud_status');
        });

        // Safe today: every booking owns exactly one payment row. The unique
        // index makes concurrent "open payment page" requests collide instead
        // of silently creating a second payment.
        Schema::table('payments', function (Blueprint $table) {
            $table->unique('booking_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['booking_id']);
            $table->dropColumn('refund_required');
        });

        Schema::dropIfExists('payment_attempts');
    }
};
