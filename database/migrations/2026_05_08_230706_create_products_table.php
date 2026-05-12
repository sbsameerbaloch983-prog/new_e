<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();
            $table->text('short_desc')->nullable();
            $table->longText('long_desc')->nullable();
            $table->decimal('price', 10, 2);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('thumbnail');
            $table->json('images')->nullable();
            $table->json('variants')->nullable();
            $table->boolean('status')->default(1);
            $table->boolean('featured')->default(0);
            $table->decimal('rating', 3, 1)->default(0);
            $table->boolean('is_trending')->default(0);
            $table->boolean('is_new')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
