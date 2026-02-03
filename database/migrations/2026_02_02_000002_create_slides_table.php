<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->foreignId('slider_id')->constrained('sliders')->cascadeOnDelete()->cascadeOnUpdate();

            // Image
            $table->string('image_path', 191)->nullable();

            // Title
            $table->string('title_text', 191)->nullable();
            $table->string('title_animation', 191)->nullable();
            $table->double('title_delay', 4, 3)->nullable();
            $table->string('title_font_color', 191)->nullable();
            $table->integer('title_font_size')->nullable();
            $table->string('title_direction', 6)->nullable();

            // Sub title
            $table->string('sub_title_text', 191)->nullable();
            $table->string('sub_title_animation', 191)->nullable();
            $table->double('sub_title_delay', 4, 3)->nullable();
            $table->string('sub_title_font_color', 191)->nullable();
            $table->integer('sub_title_font_size')->nullable();
            $table->string('sub_title_direction', 6)->nullable();

            // Description
            $table->string('description_title_text', 191)->nullable();
            $table->string('description_title_animation', 191)->nullable();
            $table->double('description_title_delay', 4, 3)->nullable();
            $table->string('description_title_font_color', 191)->nullable();
            $table->integer('description_title_font_size')->nullable();
            $table->string('description_title_direction', 6)->nullable();

            // Button
            $table->string('button_title', 191)->nullable();
            $table->string('button_link', 191)->nullable();
            $table->string('button_font_color', 20)->default('#ffffff');
            $table->string('button_bg_color', 20)->default('#000000');
            $table->string('button_position', 6)->nullable();
            $table->string('button_animation', 191)->default('fadeIn');
            $table->double('button_delay', 4, 3)->nullable();
            $table->string('is_open_in_new_window', 3)->default('Yes');

            $table->timestamps();

            $table->index('slider_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
