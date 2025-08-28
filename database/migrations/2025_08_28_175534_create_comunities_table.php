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
        Schema::create('comunities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['message', 'response'])->default('message');
            $table->enum('role', ['Inappropriate', 'spam', 'Misleading'])->default('Inappropriate');
            $table->longText('content');
            $table->integer('number')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('comunity_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // $table->foreignUuid('comunity_id')->constrained('comunities')->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('comunity_users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // $table->foreignUuid('comunity_id')->constrained('comunities')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['administrator', 'moderator', 'member'])->default('member');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comunities');
    }
};
