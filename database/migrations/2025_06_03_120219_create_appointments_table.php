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
        Schema::create('appointments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->constrained('leads')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('start_time');
            $table->time('end_time');
            $table->enum('status', [
                'scheduled', 'completed', 'quote_request', 'warranty', 
                'new_assignment', 'extra_assignment', 'canceled', 'rescheduled'
            ])->default('scheduled');
            $table->enum('team_type', ['sales', 'installation']);
            $table->foreignUuid('team_id')->nullable()->constrained('company_teams')->nullOnDelete();
            $table->string('location')->nullable();
            $table->json('coordinates')->nullable(); // For latitude/longitude
            $table->foreignUuid('assigned_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->integer('priority')->default(1); // 1-5 priority scale
            $table->decimal('estimated_duration', 3, 1)->nullable(); // Hours
            $table->boolean('is_confirmed')->default(false);
            $table->timestamp('confirmed_at')->nullable();
            $table->foreignUuid('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('route_data')->nullable(); // For route optimization
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
