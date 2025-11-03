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
            // Drop the existing video_url column
            $table->dropColumn('video_url');
        });
        
        Schema::table('homepage_contents', function (Blueprint $table) {
            // Add the new video_urls column as JSON
            $table->json('video_urls')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('homepage_contents', function (Blueprint $table) {
            // Drop the video_urls column
            $table->dropColumn('video_urls');
        });
        
        Schema::table('homepage_contents', function (Blueprint $table) {
            // Add back the video_url column as string
            $table->string('video_url')->nullable();
        });
    }
};