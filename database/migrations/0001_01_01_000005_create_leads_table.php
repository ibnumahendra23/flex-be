<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\LeadStatusEnum;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->enum('status', LeadStatusEnum::values())->default(LeadStatusEnum::NEW_LEAD->value);
            $table->string('source')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('lead_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('lead_id')->unique()->constrained('leads')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lead_addresses');
        Schema::dropIfExists('leads');
    }
};
