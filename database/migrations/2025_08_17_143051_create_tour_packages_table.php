<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tour_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('duration_id')
                ->constrained('durations')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();

            $table->string('title');
            $table->decimal('regular_price', 10, 2);
            $table->decimal('sale_price', 10, 2)->nullable();
            $table->text('package_overview')->nullable();
            $table->longText('package_description')->nullable();
            $table->string('featured_img_path', 500);
            $table->string('featured_img_alt')->nullable();
            $table->string('location')->nullable();

            $table->json('inclusions')->nullable();
            $table->json('exclusions')->nullable();
            $table->json('daily_schedule')->nullable();

            // New column for additional images
            $table->json('additional_images')->nullable(); // store multiple image paths as JSON

            $table->boolean('status')->default(1);
            $table->boolean('is_featured')->default(0);
            $table->string('meta_title')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tour_packages');
    }
};
