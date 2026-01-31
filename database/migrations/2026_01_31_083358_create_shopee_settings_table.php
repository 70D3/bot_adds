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
        Schema::create('shopee_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('partner_id')->nullable();
            $table->string('partner_key')->nullable();
            $table->string('redirect_url')->nullable();
            $table->string('base_url')->nullable()->default('https://partner.shopeemobile.com');

            $table->timestamps();

            $table->unique('user_id'); // 1 setting Shopee per user
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shopee_settings');
    }
};
