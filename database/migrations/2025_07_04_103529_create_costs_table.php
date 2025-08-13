<?php

use App\Enums\CostStatusEnum;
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
            $table->text('notes')->nullable();
            $table->enum('status', CostStatusEnum::values())->default(CostStatusEnum::CONCEPT->value);
            $table->json('tags')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('cost_attachments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('cost_id')->constrained('costs')->onDelete('cascade');
            $table->longText('name');
            $table->longText('url');
            $table->longText('path');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('costs');
        Schema::dropIfExists('cost_attachments');
    }
};
