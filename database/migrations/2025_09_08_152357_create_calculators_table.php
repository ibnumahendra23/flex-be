<?php

use App\Enums\CalculatorMaterialUnitEnum;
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
            $table->enum('unit', CalculatorMaterialUnitEnum::values())->default(CalculatorMaterialUnitEnum::M2->value);
            $table->decimal('price_per_unit', 15, 2)->default(0);
            $table->integer('quantity')->default(1);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->timestamps();
        });
        Schema::create('calculator_material_rates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_id')->constrained('calculators')->onDelete('cascade');
            $table->string('material');
            $table->decimal('price_per_day', 15, 2)->default(0);
            $table->integer('days')->default(1);
            $table->decimal('total_price', 15, 2)->default(0);
            $table->timestamps();
        });
        Schema::create('calculator_others', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('calculator_id')->constrained('calculators')->onDelete('cascade');
            $table->text('description');
            $table->decimal('costs', 15, 2)->default(0);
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
        Schema::dropIfExists('calculator_material_rates');
        Schema::dropIfExists('calculator_others');
    }
};
