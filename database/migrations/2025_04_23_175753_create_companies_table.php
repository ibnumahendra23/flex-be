<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('vat_number', 20)->nullable();
            $table->string('kvk_number', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('email')->nullable();
            $table->string('website')->nullable();
            $table->string('logo_url')->nullable();
            $table->string('logo_public_id')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended', 'archived'])->default('active');
            $table->timestamps();
        });

        Schema::create('company_addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->string('street');
            $table->string('postal_code');
            $table->string('house_number');
            $table->string('house_number_addition')->nullable();
            $table->string('city');
            $table->string('province')->nullable();
            $table->timestamps();
        });

        Schema::create('company_banks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->string('bank_name');
            $table->string('account_number');
            $table->string('iban', 20)->nullable();
            $table->string('bic')->nullable();
            $table->timestamps();
        });

        Schema::create('company_domains', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->string('domain');
            $table->string('subdomain')->nullable();
            $table->string('ssl_certificate')->nullable();
            $table->timestamps();
        });

        Schema::create('company_teams', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color')->default('#000000');
            $table->timestamps();
        });

        Schema::create('company_team_permissions', function (Blueprint $table) {
            $table->foreignUuid('company_team_id')->constrainedUuid('company_teams')->cascadeOnDelete();
            $table->foreignUuid('permission_id')->constrainedUuid('permissions')->cascadeOnDelete();
            $table->primary(['company_team_id', 'permission_id']);
            $table->timestamps();
        });

        Schema::create('company_positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('company_users', function (Blueprint $table) {
            $table->uuid('id')->primary()->default(DB::raw('(UUID())'));

            $table->foreignUuid('company_id')->constrainedUuid('companies')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrainedUuid('users')->cascadeOnDelete();
            $table->enum('status', ['invited', 'active', 'suspended', 'inactive'])->nullable();
            $table->boolean('is_owner')->default(false);
            $table->boolean('is_main')->default(false);
            $table->timestamp('joined_at')->nullable();
            $table->unique(['company_id', 'user_id']);
            $table->foreignUuid('company_role_id')->nullable()->constrainedUuid('company_user_roles')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('company_team_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_team_id')->constrainedUuid('company_teams')->cascadeOnDelete();
            $table->foreignUuid('company_user_id')->constrainedUuid('company_users')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('company_user_permissions', function (Blueprint $table) {
            $table->foreignUuid('company_user_id')->constrainedUuid('company_users')->cascadeOnDelete();
            $table->foreignUuid('permission_id')->constrainedUuid('permissions')->cascadeOnDelete();
            $table->primary(['company_user_id', 'permission_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_user_permissions');
        Schema::dropIfExists('company_team_users');
        Schema::dropIfExists('company_users');
        Schema::dropIfExists('company_positions');
        Schema::dropIfExists('company_team_permissions');
        Schema::dropIfExists('company_teams');
        Schema::dropIfExists('company_domains');
        Schema::dropIfExists('company_banks');
        Schema::dropIfExists('company_addresses');
        Schema::dropIfExists('companies');
    }
};
