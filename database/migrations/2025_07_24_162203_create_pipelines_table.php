<?php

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
            $table->text('mail_template');
            $table->timestamps();
            $table->softDeletes();
        });
        
        Schema::create('pipelines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->foreignUuid('pipeline_card_id')->constrained('pipeline_cards')->onDelete('cascade');
            $table->string('status');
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
    }
};
