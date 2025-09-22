<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\LeadStatusEnum;
use App\Enums\ReviewStatusEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', LeadStatusEnum::values())->default(LeadStatusEnum::NEW_LEAD->value);
            $table->string('source')->nullable();
            $table->decimal('woz_warde')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('lead_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->unique()->constrained('leads')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('lead_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->uuid('created_by');
            $table->longText('notes');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('lead_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->enum('category', ['photo', 'document', 'inspection']);
            $table->string('title')->nullable();
            $table->longText('name')->nullable();
            $table->longText('url')->nullable();
            $table->longText('path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('lead_reviews', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->uuid('invoice_id')->nullable();
            $table->enum('status', ReviewStatusEnum::values())->default(ReviewStatusEnum::SENT->value);
            $table->decimal('stars', 15, 2)->default(0);
            $table->text('review')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
        Schema::create('lead_wozs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->decimal('woz_value', 15, 2)->nullable();
            $table->decimal('gross_salary', 15, 2)->nullable();
            $table->string('property_type')->nullable();
            $table->integer('construction_year')->nullable();
            $table->decimal('property_size', 15, 2)->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['pending', 'in_progress', 'completed', 'failed'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_addresses');
        Schema::dropIfExists('leads');
        Schema::dropIfExists('lead_notes');
        Schema::dropIfExists('lead_documents');
        Schema::dropIfExists('lead_reviews');
        Schema::dropIfExists('lead_woz');
    }
};
