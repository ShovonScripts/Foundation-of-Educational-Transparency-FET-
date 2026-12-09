<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sliders', function (Blueprint $table) {
            $table->id();
            $table->engine = 'InnoDB';
            $table->charset = 'utf8mb4';
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 500)->nullable();
            $table->text('description')->nullable();
            $table->string('image_desktop', 255);
            $table->string('image_mobile', 255)->nullable();
            $table->string('button_text', 100)->nullable();
            $table->string('button_url', 255)->nullable();
            $table->string('overlay_color', 7)->nullable()->default('#000000');
            $table->decimal('overlay_opacity', 3, 2)->default(0.50);
            $table->enum('status', ['active', 'inactive'])->default('active')->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index('sort_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sliders');
    }
};
