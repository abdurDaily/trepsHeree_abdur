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
        Schema::create('applicant_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->integer('set_number')->default(1);

            // Make all documents nullable
            $table->string('passport_scanned_copy')->nullable();
            $table->string('bank_statement')->nullable();
            $table->string('bank_solvency_certificate')->nullable();
            $table->string('hotel_booking_copy')->nullable();
            $table->string('air_ticket_booking_copy')->nullable();
            $table->string('previous_visa_copy')->nullable();
            $table->string('marriage_certificate')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_documents');
    }
};
