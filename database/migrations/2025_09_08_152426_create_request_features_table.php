<?php

use App\Enums\FeatureStatusEnum;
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
        Schema::create('request_features', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('created_by')->constrained('users')->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', FeatureStatusEnum::values())->default(FeatureStatusEnum::IDEA->value);
            $table->integer('likes')->default(0);
            $table->integer('dislikes')->default(0);
            $table->integer('comments')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('request_feature_reactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_feature_id')->constrained('request_features')->onDelete('cascade');
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('reaction', ['like', 'dislike']);
            $table->timestamps();
        });

        Schema::create('request_feature_comments', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('request_feature_id')->constrained('request_features')->onDelete('cascade');
            $table->foreignUuid('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->text('comment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('request_features');
        Schema::dropIfExists('request_features_reactions');
        Schema::dropIfExists('request_features_comments');
    }
};
