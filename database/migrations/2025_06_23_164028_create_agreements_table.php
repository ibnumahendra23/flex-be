<?php

use App\Enums\AgreementPaymentStatusEnum;
use App\Enums\AgreementStatusEnum;
use App\Enums\AgreementPaymentMethodEnum;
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
        Schema::create('agreements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('agreement_number')->unique();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->uuid('appointment_id')->nullable();
            $table->uuid('created_by')->nullable();
            $table->string('description');
            $table->string('description_work')->nullable();
            $table->integer('warranty')->default(0);
            $table->date('start_date')->nullable();
            $table->enum('status', AgreementStatusEnum::values())->default(AgreementStatusEnum::CONCEPT->value);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->enum('discount_type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('total_inc_vat', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2);
            $table->text('general_term_conditions');
            $table->string('customer_signature')->nullable();
            $table->text('reject_reason')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('rejected_at')->nullable();
            $table->timestamp('revised_at')->nullable();
            $table->string('pdf_url')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('agreement_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('agreement_quotes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->foreignUuid('quote_id')->constrained('quotes')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('agreement_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->uuid('quote_id')->nullable();
            $table->decimal('quantity', 8, 2)->default(1);
            $table->string('product_id')->nullable();
            $table->string('unit')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('unit_price', 15, 2);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->timestamps();
        });
        Schema::create('agreement_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->enum('payment_method', AgreementPaymentMethodEnum::values())->default(AgreementPaymentMethodEnum::BANK_TRANSFER->value);
            $table->decimal('total_cash', 15, 2);
            $table->timestamps();
        });
        Schema::create('agreement_payment_terms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained('agreement_payments')->onDelete('cascade');
            $table->string('description');
            $table->enum('status', AgreementPaymentStatusEnum::values())->default(AgreementPaymentStatusEnum::BY_ORDER->value);
            $table->decimal('percentage', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
        });
        Schema::create('agreement_exclusions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->string('description');
            $table->timestamps();
        });
        Schema::create('agreement_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->longText('name');
            $table->longText('url');
            $table->longText('path');
            $table->timestamps();
        });

        Schema::create('agreement_revisions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('agreement_id')->constrained('agreements')->onDelete('cascade');
            $table->longText('note');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agreements');
        Schema::dropIfExists('agreement_leads');
        Schema::dropIfExists('agreement_quote');
        Schema::dropIfExists('agreement_activity');
        Schema::dropIfExists('agreement_payment');
        Schema::dropIfExists('agreement_payment_term');
        Schema::dropIfExists('agreement_exclusions');
        Schema::dropIfExists('agreement_attachments');
        Schema::dropIfExists('agreement_revisions');
    }
};
