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
    Schema::create('order_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('order_id')->constrained()->onDelete('cascade');
        $table->enum('material', ['Glass','Plastic','Polycarbonate']);
        $table->enum('lens_type', ['Single Vision','Bifocal','Progressive','Flattop']);
        $table->string('lens_name')->nullable();
        $table->string('order_number')->nullable();
        $table->string('optician_ref_no')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
