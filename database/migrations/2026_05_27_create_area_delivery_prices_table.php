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
        Schema::create('area_delivery_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_id')
                ->constrained('areas')
                ->onDelete('cascade');
            $table->foreignId('restaurant_id')
                ->constrained('clients')
                ->onDelete('cascade');
            $table->decimal('delivery_price', 10, 2);
            $table->integer('estimated_delivery_time')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Unique constraint to prevent duplicate delivery prices for same area-restaurant combination
            $table->unique(['area_id', 'restaurant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('area_delivery_prices');
    }
};
