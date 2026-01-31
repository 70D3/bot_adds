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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('social_account_id')->nullable()->constrained()->nullOnDelete();

            $table->string('platform');   // redundan dari social_account, tapi memudahkan query
            $table->text('caption')->nullable();
            $table->string('image_url')->nullable();

            // draft (dibuat, belum dijadwalkan)
            // scheduled (sudah ada scheduled_at, menunggu dieksekusi)
            // published (berhasil post)
            // failed (gagal, cek error_message)
            $table->string('status')->default('draft');

            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('published_at')->nullable();

            $table->text('error_message')->nullable();
            $table->string('external_post_id')->nullable(); // ID posting di platform (opsional)

            $table->timestamps();

            $table->index(['status', 'scheduled_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
