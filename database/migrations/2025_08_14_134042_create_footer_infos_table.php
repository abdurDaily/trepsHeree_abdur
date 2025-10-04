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
        Schema::create('footer_infos', function (Blueprint $table) {
            $table->id();

            // Logo and short description
            $table->string('logo')->nullable();
            $table->string('logo_width')->nullable(); // optional width
            $table->text('short_description')->nullable();

            
            $table->json('our_company')->nullable();

            // Stay Updated section
            $table->text('stay_updated_description')->nullable();
            $table->json('emails')->nullable();

            // Contact information
            $table->json('contact_numbers')->nullable();
            $table->text('location')->nullable();

            // WhatsApp info (single number)
            $table->string('whatsapp_number')->nullable();
            $table->string('whatsapp_message')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('footer_infos');
    }
};
