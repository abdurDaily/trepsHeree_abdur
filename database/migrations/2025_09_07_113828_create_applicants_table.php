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
        Schema::create('applicants', function (Blueprint $table) {
            $table->id();

            // Primary Contact (Traveler)
            $table->string('given_name');           // First & Middle Name
            $table->string('surname');              // Last Name
            $table->string('phone_1');              // Primary phone
            $table->string('phone_2')->nullable();  // Secondary phone
            $table->string('email')->unique();      // Email
            $table->text('address');                // Current Address

            // Visa Information
            $table->enum('visa_type', [
                'tourist',
                'business',
                'student',
                'work',
                'transit',
                'other'
            ])->default('tourist');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicants');
    }
};
