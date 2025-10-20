<?php

use App\Enums\AppointmentStatusEnum;
use App\Enums\AppointmentTypeEnum;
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
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('appointment_number')->unique();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->uuid('company_team_id')->nullable();
            $table->uuid('assigned_user_id')->nullable();
            $table->uuid('pipeline_id')->nullable();
            $table->uuid('created_by')->nullable();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', AppointmentStatusEnum::values())->default(AppointmentStatusEnum::SCHEDULED->value);
            $table->enum('appointment_type', AppointmentTypeEnum::values())->default(AppointmentTypeEnum::QUOTATION->value);
            $table->date('date');
            $table->uuid('company_agenda_id');
            $table->decimal('woz_warde')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('appointment_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('appointment_invoices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignUuid('invoice_id')->constrained('invoices')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('appointment_tasks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_team_id')->constrained('company_teams')->onDelete('cascade');
            $table->uuid('created_by')->nullable();
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->enum('status', ['open', 'in_progress', 'completed', 'cancelled'])->default('open');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('appointment_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->timestamps();
        });

        Schema::create('appointment_notes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->uuid('created_by');
            $table->text('note');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('appointment_leads');
        Schema::dropIfExists('appointment_tasks');
        Schema::dropIfExists('appointment_addresses');
        Schema::dropIfExists('appointment_notes');
    }
};
