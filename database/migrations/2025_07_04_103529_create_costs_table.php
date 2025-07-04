<?php

use App\Enums\CostTypeMaterialEnum;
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
        Schema::create('costs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->uuid('project_id')->nullable();
            $table->string('company');
            $table->date('due_date');
            $table->string('description');
            $table->enum('type', CostTypeMaterialEnum::values())->default(CostTypeMaterialEnum::MATERIAL->value);
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('percentage', 15, 2)->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->text('notes');
            $table->enum('voucher', ['no_voucher', 'upload_voucher', 'upload_voucher_leter'])->default('no_voucher');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costs');
    }
};
