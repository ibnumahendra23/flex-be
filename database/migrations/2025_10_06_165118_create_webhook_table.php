<?php

use App\Enums\WebhookTypeEnum;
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
        // Schema::create('webhooks', function (Blueprint $table) {
        //     $table->uuid('id')->primary();
        //     $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
        //     $table->string('name');
        //     $table->enum('platform_type', [WebhookTypeEnum::values()])->default(WebhookTypeEnum::TRUST->value);
        //     $table->enum('status', ['active', 'inactive'])->default('active');
        //     $table->string('url');
        //     $table->text('description')->nullable();
        //     $table->timestamps();
        //     $table->softDeletes();
        // });

        // Schema::create('webhook_environments', function (Blueprint $table) {
        //     $table->uuid('id')->primary();
        //     $table->foreignUuid('webhook_id')->constrained('webhooks')->onDelete('cascade');
        //     $table->string('environment');
        //     $table->string('value');
        //     $table->timestamps();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::dropIfExists('webhooks');
        // Schema::dropIfExists('webhook_environments');
    }
};
