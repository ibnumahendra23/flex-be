<?php

use App\Enums\SupportCategoryEnum;
use App\Enums\SupportStatusEnum;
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
        Schema::create('supports', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('ticket_number');
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->foreignUuid('user_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->string('subject');
            $table->enum('status', SupportStatusEnum::values())->default(SupportStatusEnum::OPEN->value);
            $table->enum('priority', ['low', 'middle', 'high'])->default('low');
            $table->enum('category', SupportCategoryEnum::values())->default(SupportCategoryEnum::TECHNICAL->value);
            $table->string('tags')->nullable();
            $table->timestamps();
        });
        Schema::create('support_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('support_id')->constrained('supports')->onDelete('cascade');
            $table->foreignUuid('user_id')->constrained('users')->onDelete('cascade');
            $table->text('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supports');
        Schema::dropIfExists('support_message');
    }
};
