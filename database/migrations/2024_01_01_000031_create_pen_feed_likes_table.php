<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pen_feed_likes', function (Blueprint $table) {
            $table->id();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('pen_feed_post_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'pen_feed_post_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pen_feed_likes');
    }
};
