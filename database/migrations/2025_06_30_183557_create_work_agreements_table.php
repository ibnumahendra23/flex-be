<?php

use App\Enums\AgreementPaymentMethodEnum;
use App\Enums\AgreementPaymentStatusEnum;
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
        Schema::create('work_agreements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->integer('warranty')->default(0);
            $table->text('terms_and_conditions');
            $table->timestamps();
        });
        Schema::create('work_agreement_payments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('work_agreement_id')->constrained('work_agreements')->onDelete('cascade');
            $table->enum('payment_method', AgreementPaymentMethodEnum::values())->default(AgreementPaymentMethodEnum::BANK_TRANSFER->value);
            $table->decimal('total_cash', 15, 2);
            $table->timestamps();
        });
        Schema::create('work_agreement_payment_terms', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_id')->constrained('work_agreement_payments')->onDelete('cascade');
            $table->string('description');
            $table->enum('status', AgreementPaymentStatusEnum::values())->default(AgreementPaymentStatusEnum::BY_ORDER->value);
            $table->integer('percentage')->default(0);
            $table->decimal('total_price', 15, 2);
            $table->timestamps();
        });
        Schema::create('work_agreement_exclusions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('work_agreement_id')->constrained('work_agreements')->onDelete('cascade');
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('work_agreements');
        Schema::dropIfExists('work_agreement_payments');
        Schema::dropIfExists('work_agreement_payment_terms');
        Schema::dropIfExists('work_agreement_exclusions');
    }
};
