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
        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->foreignId("created_by")->constrained("users", "id")->onUpdate("cascade");
            $table->string('country_name');                          // Country name
            $table->string('slug')->unique();                        // Slug for SEO
            $table->string('image')->nullable();                     // Image path
            $table->string('img_alt_text')->nullable();              // Image alt text
            $table->boolean('status')->default(0);                   // 1 = Active, 0 = Inactive
            $table->boolean('feature')->default(0);                  // 1 = Featured, 0 = Not Featured
            $table->string('meta_title')->nullable();                // Meta Title
            $table->text('meta_keywords')->nullable();               // Meta Keywords
            $table->text('meta_description')->nullable();            // Meta Description
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('countries');
    }
};
