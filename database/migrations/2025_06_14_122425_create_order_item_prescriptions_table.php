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
    Schema::create('order_item_prescriptions', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_item_id')->constrained()->onDelete('cascade');
        $table->enum('side', ['R', 'L']);
        $table->decimal('sph', 4, 2)->nullable();
        $table->decimal('cyl', 4, 2)->nullable();
        $table->integer('axis')->nullable();
        $table->decimal('add_value', 4, 2)->nullable();
        $table->decimal('prism', 4, 2)->nullable();
        $table->decimal('qty', 4, 2)->nullable();
        $table->decimal('pd', 5, 2)->nullable();
        $table->boolean('stock')->default(false);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_item_prescriptions');
    }
};
