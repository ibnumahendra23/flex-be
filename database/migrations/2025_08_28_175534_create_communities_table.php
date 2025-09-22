<?php

use App\Enums\CommunityTypeEnum;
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
        Schema::create('community_groups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('comunities', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->uuid('reply_to')->nullable();
            $table->foreignUuid('community_group_id')->constrained('community_groups')->onDelete('cascade');
            $table->enum('type', CommunityTypeEnum::values())->default(communityTypeEnum::GENERAL->value);
            $table->string('title');
            $table->longText('content');
            $table->longText('name')->nullable();
            $table->longText('url')->nullable();
            $table->longText('path')->nullable();
            $table->integer('likes')->default(0);
            $table->integer('dis_likes')->default(0);
            $table->integer('comments')->default(0);
            $table->integer('views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_likes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('community_id')->constrained('comunities')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('type', ['like', 'dislike'])->default('like');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_rules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description');
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_moderators', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['administrator', 'moderator'])->default('moderator');
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('community_user_blocks', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignUuid('blocked_by')->constrained('users')->onDelete('cascade');
            $table->integer('duration')->default(0);
            $table->enum('duration_type', ['daily', 'weekly', 'monthly', 'yearly', 'permanent'])->default('daily');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('community_groups');
        Schema::dropIfExists('comunities');
        Schema::dropIfExists('community_rules');
        Schema::dropIfExists('community_moderators');
        Schema::dropIfExists('community_user_blocks');
        Schema::dropIfExists('community_likes');
    }
};
