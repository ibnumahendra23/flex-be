<?php

use App\Enums\AppointmentStatusEnum;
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
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', AppointmentStatusEnum::values())->default(AppointmentStatusEnum::SCHEDULED->value);
            $table->string('appointment_type');

            // $table->enum('team_type', ['sales', 'installation']);
            // $table->foreignUuid('team_id')->nullable()->constrained('company_teams')->nullOnDelete();
            // $table->string('location')->nullable();
            // $table->json('coordinates')->nullable(); // For latitude/longitude
            $table->uuid('assigned_user_id')->nullable();
            // $table->text('notes')->nullable();
            $table->integer('priority')->default(1); // 1-5 priority scale
            $table->decimal('estimated_duration', 3, 1)->nullable(); // Hours
            // $table->boolean('is_confirmed')->default(false);
            // $table->timestamp('confirmed_at')->nullable();
            // $table->foreignUuid('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            // $table->json('route_data')->nullable(); // For route optimization
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('appointment_leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->foreignUuid('lead_id')->constrained('leads')->onDelete('cascade');
            $table->timestamps();
        });
        Schema::create('appointment_dates', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('appointment_id')->constrained('appointments')->onDelete('cascade');
            $table->uuid('company_team_id')->nullable();
            $table->date('date');
            $table->time('time');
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
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('appointment_leads');
        Schema::dropIfExists('appointment_dates');
        Schema::dropIfExists('appointment_tasks');
        Schema::dropIfExists('appointment_addresses');
    }
};
