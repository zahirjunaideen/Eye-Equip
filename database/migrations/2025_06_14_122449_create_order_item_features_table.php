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
    Schema::create('order_item_features', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
        $table->enum('coating', ['Uncoat','Hard Coat','HMC Purple','HMC Green','HMC Satin Green','HMC Satin Blue','Bluegard']);
        $table->string('tint_color')->nullable();
        $table->text('additional_info')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_features');
    }
};
