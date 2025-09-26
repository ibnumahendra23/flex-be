<?php

use App\Enums\CompanyTeamTypeEnum;
use App\Enums\CompanyInvitationStatusEnum;
use App\Enums\CompanyUserStatusEnum;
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
            $table->string('stripe_id')->nullable()->index();
            $table->string('pm_type')->nullable();
            $table->string('pm_last_four', 4)->nullable();
            $table->timestamp('trial_ends_at')->nullable();
            $table->timestamps();
        });

        Schema::create('company_domains', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('domain');
            $table->string('subdomain')->nullable();
            $table->string('ssl_certificate')->nullable();
            $table->timestamps();
        });

        Schema::create('company_teams', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color')->default('#000000');
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->enum('type', CompanyTeamTypeEnum::values())->default(CompanyTeamTypeEnum::Executive->value);
            $table->timestamps();
        });

        Schema::create('company_user_roles', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('company_role_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_user_role_id')->constrained('company_user_roles')->cascadeOnDelete();
            $table->foreignUuid('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('company_positions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });



        Schema::create('company_users', function (Blueprint $table) {
            $table->uuid('id')->primary()->default();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('company_user_role_id')->nullable()->constrained('company_user_roles')->nullOnDelete();
            $table->enum('status', CompanyUserStatusEnum::values())->default(CompanyUserStatusEnum::ACTIVE->value);
            $table->boolean('is_owner')->default(false);
            $table->boolean('is_main')->default(false);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->decimal('day_rate', 15, 2)->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('company_team_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_team_id')->constrained('company_teams')->cascadeOnDelete();
            $table->foreignUuid('company_user_id')->constrained('company_users')->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('company_user_permissions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_user_id')->constrained('company_users')->cascadeOnDelete();
            $table->foreignUuid('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->timestamps();
        });

        Schema::create('company_invitations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('invited_by')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('company_user_role_id')->nullable()->constrained('company_user_roles')->nullOnDelete();
            $table->string('name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->enum('status', CompanyInvitationStatusEnum::values())->default(CompanyInvitationStatusEnum::INVITED->value);
            $table->string('token')->unique();
            $table->json('work_days')->nullable();
            $table->decimal('day_rate', 15, 2);
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['company_id', 'email', 'status']); // ensure no duplicate active invitation
        });

        Schema::create('company_customers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['invited', 'active', 'inactive'])->default('active');
            $table->timestamps();
        });
        Schema::create('company_reputations', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('company_id')->constrained('companies')->cascadeOnDelete();
            $table->boolean('auto_sent_review')->default(true);
            $table->integer('delay')->default(0);
            $table->decimal('min_display_rating', 15, 2)->default(0);
            $table->text('subject');
            $table->text('mail_template');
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
        Schema::dropIfExists('companies');
        Schema::dropIfExists('company_reputations');
    }
};
