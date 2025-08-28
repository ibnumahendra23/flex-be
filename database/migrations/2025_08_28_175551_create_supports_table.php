<?php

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
            $table->string('ticket_number')->unique();
            $table->foreignUuid('company_id')->constrained('companies')->onDelete('cascade');
            $table->text('message');
            $table->enum('status', SupportStatusEnum::values())->default(SupportStatusEnum::OPEN->value);
            $table->enum('priority', ['low', 'middle', 'high'])->default('low');
            $table->foreignUuid('assigned_to')->nullable()->constrained('users')->onDelete('cascade');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supports');
    }
};
