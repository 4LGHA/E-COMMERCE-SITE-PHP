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
        Schema::create('vendor_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('vendor_id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('payout_id')->nullable();
            $table->decimal('gross_amount', 10, 2); // Total sale amount
            $table->decimal('commission_rate', 5, 4); // Commission rate at time of sale
            $table->decimal('commission_amount', 10, 2); // Platform commission
            $table->decimal('net_amount', 10, 2); // Amount vendor receives
            $table->enum('status', ['pending', 'paid_out', 'disputed', 'refunded'])->default('pending');
            $table->timestamp('earned_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['vendor_id', 'status']);
            $table->index(['order_id', 'product_id']);
            $table->index(['payout_id', 'status']);
            $table->index('earned_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_earnings');
    }
};
