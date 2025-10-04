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
        Schema::create('tracker_settings', function (Blueprint $table) {
            $table->id();
            $table->string('google_tag_manager_id')->nullable();
            $table->string('fb_dataset_id')->nullable();
            $table->longText('fb_access_token')->nullable();
            $table->string('fb_catalog')->nullable();
            $table->longText('fb_test_event')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracker_settings');
    }
};
