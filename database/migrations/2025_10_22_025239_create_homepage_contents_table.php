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
        Schema::create('homepage_contents', function (Blueprint $table) {
            $table->id();
            $table->json('general_info')->nullable(); // Store general info as JSON
            $table->json('career_opportunities')->nullable(); // Store career opportunities as JSON
            $table->json('regular_faculty')->nullable(); // Store regular faculty as JSON
            $table->json('special_faculty')->nullable(); // Store special faculty as JSON
            $table->json('laboratories')->nullable(); // Store laboratories as JSON
            $table->json('video_urls')->nullable(); // Store video URLs as JSON array
            $table->json('activities')->nullable(); // Store activities as JSON
            $table->json('student_works')->nullable(); // Store student works as JSON
            $table->json('alumni')->nullable(); // Store alumni as JSON
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('homepage_contents');
    }
};
