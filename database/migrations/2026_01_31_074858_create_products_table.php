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
            $table->foreignId('shop_id')->constrained()->cascadeOnDelete();

            $table->string('product_id_external'); // ID produk di Shopee
            $table->string('name');
            $table->decimal('price', 15, 2);
            $table->integer('stock')->default(0);

            $table->string('image_url')->nullable();
            $table->string('shopee_url')->nullable();
            $table->text('description')->nullable();

            $table->string('status')->default('active'); // active, inactive, deleted, dll
            $table->timestamp('last_synced_at')->nullable();

            $table->timestamps();

            $table->unique(['shop_id', 'product_id_external']);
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
