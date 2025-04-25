<?php

use App\Enums\RoleEnum;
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
        Schema::create('company_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrainedUuid('users')->cascadeOnDelete();
            $table->enum('status', ['invited', 'active', 'suspended', 'inactive'])->nullable();
            $table->boolean('is_owner')->default(false);
            $table->timestamp('joined_at')->nullable();
            $table->unique(['company_id', 'user_id']);
            $table->foreignUuid('company_role_id')->nullable()->constrainedUuid('company_roles')->nullOnDelete();

            $table->timestamps();
        });

        Schema::create('company_user_positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_user_id')->constrainedUuid('company_users')->cascadeOnDelete();
            $table->foreignUuid('position_id')->constrainedUuid('positions')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_users');
        Schema::dropIfExists('company_user_positions');
    }
};
