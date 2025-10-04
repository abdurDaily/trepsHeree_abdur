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
        Schema::create('meta_tags', function (Blueprint $table) {
            $table->id();

            // Optional page slug for per-page SEO
            $table->string('page_slug', 255)->unique()->nullable();

            // Meta tags
            $table->string('meta_author')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->mediumText('meta_keywords')->nullable();

            // Open Graph (OG)
            $table->string('og_title')->nullable();
            $table->string('og_site_name')->nullable();
            $table->text('og_description')->nullable();
            $table->string('og_image_path', 255)->nullable();
            $table->string('og_url', 255)->nullable()->index();
            $table->string('og_type', 50)->default('website');

            // Twitter Card
            $table->string('twitter_card', 50)->default('summary_large_image');
            $table->string('twitter_title')->nullable();
            $table->text('twitter_description')->nullable();
            $table->string('twitter_image_path', 255)->nullable();

            // SEO essentials
            $table->string('canonical_url', 255)->nullable()->unique();
            $table->string('robots_directives', 255)->nullable()->default('index, follow');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('meta_tags');
    }
};
