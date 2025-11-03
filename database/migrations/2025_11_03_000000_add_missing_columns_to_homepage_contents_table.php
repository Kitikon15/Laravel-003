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
        Schema::table('homepage_contents', function (Blueprint $table) {
            // Remove the old images and other_content columns
            $table->dropColumn(['images', 'other_content']);
            
            // Add the missing columns
            $table->json('regular_faculty')->nullable();
            $table->json('special_faculty')->nullable();
            $table->json('laboratories')->nullable();
            $table->json('video_urls')->nullable();
            $table->json('activities')->nullable();
            $table->json('student_works')->nullable();
            $table->json('alumni')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homepage_contents', function (Blueprint $table) {
            // Drop the new columns
            $table->dropColumn([
                'regular_faculty',
                'special_faculty',
                'laboratories',
                'video_urls',
                'activities',
                'student_works',
                'alumni'
            ]);
            
            // Add back the old columns
            $table->json('images')->nullable();
            $table->json('other_content')->nullable();
        });
    }
};