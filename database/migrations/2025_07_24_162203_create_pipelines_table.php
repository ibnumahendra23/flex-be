<?php

use App\Enums\PipelineCategoryEnum;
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
        Schema::create('pipeline_cards', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->string('color');
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('send_email_automatic')->default(false);
            $table->string('subject');
            $table->text('mail_template');
            $table->enum('category', PipelineCategoryEnum::values())->default(PipelineCategoryEnum::NEW_LEAD->value);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('pipelines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->uuidMorphs('moduleable');
            $table->foreignUuid('pipeline_card_id')->constrained('pipeline_cards')->onDelete('cascade');
            $table->integer('warranty')->nullable();
            $table->date('on_deleted_at')->nullable();
            $table->timestamps();
        });
        Schema::create('pipeline_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pipeline_id')->constrained('pipelines')->cascadeOnDelete();
            $table->uuid('created_by');
            $table->text('notes');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('pipeline_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('pipeline_id')->constrained('pipelines')->cascadeOnDelete();
            $table->enum('type', ['quote', 'agreement', 'invoice']);
            $table->uuid('type_id')->nullable();
            $table->longText('name')->nullable();
            $table->longText('url')->nullable();
            $table->longText('path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pipelines');
        Schema::dropIfExists('pipeline_cards');
        Schema::dropIfExists('pipeline_notes');
        Schema::dropIfExists('pipeline_documents');
    }
};
