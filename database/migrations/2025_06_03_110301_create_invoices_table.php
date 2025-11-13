<?php

use App\Enums\InvoiceStatusEnum;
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
        Schema::create('invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('invoice_number')->unique();
            $table->string('stripe_invoice_id')->nullable()->unique();
            $table->string('hosted_invoice_url')->nullable();
            $table->string('pdf_url')->nullable();
            $table->foreignUuid('project_id')->nullable()->constrained('projects')->nullOnDelete();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->uuid('pipeline_id')->nullable();
            $table->uuid('appointment_id')->nullable();
            $table->uuid('created_by')->nullable();
            $table->text('description')->nullable();
            $table->date('payment_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->enum('status', InvoiceStatusEnum::values())->default(InvoiceStatusEnum::CONCEPT->value);
            $table->text('notes')->nullable();

            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('total_inc_vat', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('signature_customer')->nullable();

            $table->timestamp('sent_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('revised_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('invoice_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->timestamps();
        });

        Schema::create('invoice_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('invoice_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->longText('name');
            $table->longText('url');
            $table->longText('path');
            $table->timestamps();
        });

        Schema::create('invoice_revisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->longText('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('invoice_addresses');
        Schema::dropIfExists('invoice_leads');
        Schema::dropIfExists('invoice_attachments');
        Schema::dropIfExists('invoice_revisions');
    }
};
