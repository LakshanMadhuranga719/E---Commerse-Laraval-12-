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
        Schema::create('slides', function (Blueprint $table) {
            $table->id();
            $table->string('tagline');          // VARCHAR column for a short tagline
            $table->string('title');            // VARCHAR column for the main title
            $table->string('subtitle');         // VARCHAR column for a subtitle
            $table->string('link');             // VARCHAR column for a URL or internal link
            $table->string('image');            // VARCHAR column for an image path or filename
            $table->boolean('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('slides');
    }
};
