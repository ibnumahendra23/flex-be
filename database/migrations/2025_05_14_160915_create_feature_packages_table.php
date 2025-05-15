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
        Schema::create('feature_packages', function (Blueprint $table) {
            $table->uuid('feature_id');
            $table->uuid('package_id');
            $table->enum('type', ['monthly', 'yearly'])->default('monthly');

            $table->primary(['feature_id', 'package_id', 'type']);
            $table->foreign('feature_id')->references('id')->on('features')->cascadeOnDelete();
            $table->foreign('package_id')->references('id')->on('packages')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feature_packages');
    }
};
