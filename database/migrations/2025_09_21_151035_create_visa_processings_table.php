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
            Schema::create('visa_processings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('country_id');
                $table->string('title');
                $table->string('slug')->unique();
                $table->json('visa_type')->nullable();
                $table->string('validity')->nullable();
                $table->string('stay_duration')->nullable();
                $table->string('processing_time')->nullable();
                $table->decimal('fee', 10, 2)->nullable();
                $table->decimal('service_charge', 10, 2)->nullable();
                $table->decimal('total_cost', 10, 2)->nullable();
                $table->longText('requirements')->nullable();
                $table->json('procedure')->nullable();
                $table->json('eligibility')->nullable();
                $table->json('document_checklist')->nullable();
                $table->json('processing_steps')->nullable();
                $table->longText('overview')->nullable();
                $table->longText('benefits')->nullable();
                $table->longText('notes')->nullable();
                $table->json('faqs')->nullable();
                $table->string('embassy_fee_included')->nullable();
                $table->string('extension_available')->nullable();
                $table->string('support_contact')->nullable();
                $table->string('apply_link')->nullable();
                $table->boolean('status')->default(1);
                $table->boolean('featured')->default(0);
                $table->string('meta_title')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->text('meta_description')->nullable();
                $table->string('featured_img')->nullable();       // <-- This was missing
                $table->json('additional_img')->nullable();      // <-- This was missing
                $table->timestamps();
            });
        }

        /**
         * Reverse the migrations.
         */
        public function down(): void
        {
            Schema::dropIfExists('visa_processings');
        }
    };
