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
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('post_id')->nullable()->constrained('posts')->nullOnDelete();
            $table->string('platform');
            $table->integer('status_code')->nullable();

            $table->longText('request_payload')->nullable();
            $table->longText('response_payload')->nullable();

            $table->timestamps();

            $table->index(['platform', 'status_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
