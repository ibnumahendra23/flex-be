<?php

use App\Enums\ProjectStatusEnum;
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
        Schema::create('projects', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('project_number')->unique();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('status', ProjectStatusEnum::values())->default(ProjectStatusEnum::ACTIVE->value);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('budget', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('project_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->timestamps();
        });
        Schema::create('project_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('lead_id');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_quotes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('quote_id');
            $table->timestamps();
        });
        Schema::create('project_agreements', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('agreement_id');
            $table->timestamps();
        });
        Schema::create('project_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('invoice_id');
            $table->timestamps();
        });
        Schema::create('project_staffs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('company_users_id');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_materials', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->text('description');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_transports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->text('description');
            $table->decimal('amount', 15, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_photos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->longText('name');
            $table->longText('url');
            $table->longText('path');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_documents', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->enum('type', ['quote', 'agreement', 'invoice']);
            $table->uuid('type_id')->nullable();
            $table->longText('name')->nullable();
            $table->longText('url')->nullable();
            $table->longText('path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('created_by');
            $table->uuid('assign_to')->nullable();
            $table->text('notes');
            $table->timestamps();
        });

        Schema::create('project_tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('created_by')->nullable();
            $table->uuid('assign_to')->nullable();
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['open', 'in_progress', 'completed', 'cancelled'])->default('open');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('appointment_id');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('project_costs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('project_id')->constrained('projects')->cascadeOnDelete();
            $table->uuid('cost_id');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
        Schema::dropIfExists('project_addresses');
        Schema::dropIfExists('project_leads');
        Schema::dropIfExists('project_quotes');
        Schema::dropIfExists('project_agreements');
        Schema::dropIfExists('project_invoices');
        Schema::dropIfExists('project_staffs');
        Schema::dropIfExists('project_materials');
        Schema::dropIfExists('project_transports');
        Schema::dropIfExists('project_photos');
        Schema::dropIfExists('project_documents');
        Schema::dropIfExists('project_notes');
        Schema::dropIfExists('project_tasks');
        Schema::dropIfExists('project_appointments');
        Schema::dropIfExists('project_costs');
    }
};
