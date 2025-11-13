<?php

use App\Enums\QuoteStatusEnum;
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
        Schema::create('quotes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('quote_number')->unique();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->uuid('pipeline_id')->nullable();
            $table->uuid('appointment_id')->nullable();
            $table->uuid('created_by')->nullable();
            $table->text('description')->nullable();
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('total_inc_vat', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->enum('status', QuoteStatusEnum::values())->default(QuoteStatusEnum::DRAFT->value);
            $table->date('valid_until')->nullable();
            $table->date('expiration_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('customer_signature')->nullable();
            $table->text('reject_reason')->nullable();
            $table->timestamp('planned_start_date')->nullable();
            $table->timestamp('concept_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('revised_at')->nullable();
            $table->string('pdf_url')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('quote_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quote_id')->constrained('quotes')->onDelete('cascade');
            $table->longText('name');
            $table->longText('url');
            $table->longText('path');
            $table->timestamps();
        });
        Schema::create('quote_revisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('quote_id')->constrained('quotes')->onDelete('cascade');
            $table->longText('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
        Schema::dropIfExists('quote_attachments');
        Schema::dropIfExists('quote_revisions');
    }
};
