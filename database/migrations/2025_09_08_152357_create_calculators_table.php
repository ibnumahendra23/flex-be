<?php

use App\Enums\CalculatorMaterialCategoryEnum;
use App\Enums\CalculatorMaterialTypeEnum;
use App\Enums\CalculatorTypeEnum;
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
        Schema::create('calculators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date')->nullable();
            $table->enum('type', CalculatorTypeEnum::values())->default(CalculatorTypeEnum::PLAT->value);
            $table->enum('complexity', ['simple', 'average', 'complex'])->default('simple');
            $table->decimal('area', 15, 2)->default(0);
            $table->integer('profit_margin')->default(0);
            $table->decimal('vat_amount', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('calculator_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_id')->constrained('calculators')->onDelete('cascade');
            $table->string('material');
            $table->string('unit');
            $table->enum('category', CalculatorMaterialCategoryEnum::values())->default(CalculatorMaterialCategoryEnum::ROOF_TILES->value);
            $table->enum('type', CalculatorMaterialTypeEnum::values())->default(CalculatorMaterialTypeEnum::CERAMIC_ROOF_TILES->value);
            $table->decimal('cogs', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('calculator_receipts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_id')->constrained('calculators')->onDelete('cascade');
            $table->foreignUuid('company_product_id')->constrained('company_products')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('calculator_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_receipt_id')->constrained('calculator_receipts')->onDelete('cascade');
            $table->foreignUuid('calculator_id')->constrained('calculators')->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('calculator_material_sections', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_section_id')->constrained('calculator_sections')->onDelete('cascade');
            $table->foreignUuid('calculator_material_id')->constrained('calculator_materials')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('calculators');
        Schema::dropIfExists('calculator_materials');
        Schema::dropIfExists('calculator_receipts');
        Schema::dropIfExists('calculator_sections');
        Schema::dropIfExists('calculator_material_sections');
    }
};
