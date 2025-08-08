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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();
            $table->foreignId('category_id')->constrained('product_categories')->onDelete('cascade');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->string('barcode')->unique();
            $table->string('internal_code')->unique();
            $table->string('sku')->unique();
            $table->string('size_code')->nullable();
            $table->string('uom_code'); // Unit of Measure
            $table->integer('quantity_code')->default(0);
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->decimal('discount_percentage', 5, 2)->default(0);
            $table->enum('status', ['Y', 'N'])->default('Y'); // Active status
            $table->json('images')->nullable(); // Store array of image paths
            $table->integer('stock_quantity')->default(0);
            $table->integer('min_stock')->default(0);
            $table->boolean('track_stock')->default(true);
            $table->timestamps();
            
            $table->index('barcode');
            $table->index('internal_code');
            $table->index('sku');
            $table->index('category_id');
            $table->index('branch_id');
            $table->index(['status', 'branch_id']);
            $table->index('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};