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
        Schema::create('delivery_trackings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('logistics_partner_id')->constrained('users')->onDelete('cascade');
            $table->enum('status', [
                'picked_up', 'in_transit', 'out_for_delivery', 
                'delivered', 'failed_delivery', 'returned'
            ]);
            $table->text('description');
            $table->string('location')->nullable();
            $table->json('coordinates')->nullable(); // Lat/Lng
            $table->json('photos')->nullable(); // Array of photo URLs
            $table->timestamp('tracked_at');
            $table->timestamps();

            $table->index(['order_id', 'tracked_at']);
            $table->index(['logistics_partner_id', 'tracked_at']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delivery_trackings');
    }
};
