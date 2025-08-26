<?php

use App\Enums\FaqCategoryEnum;
use App\Enums\FaqStatusEnum;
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
        Schema::create('faqs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('question');
            $table->text('answer');
            $table->enum('type', ['text', 'video', 'image'])->default('text');
            $table->enum('category', FaqCategoryEnum::values())->default(FaqCategoryEnum::GENERAL->value);
            $table->enum('status', FaqStatusEnum::values())->default(FaqStatusEnum::PUBLISHED->value);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faqs');
    }
};
