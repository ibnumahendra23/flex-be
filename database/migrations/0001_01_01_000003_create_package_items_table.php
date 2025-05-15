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
        Schema::create('package_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('package_id');
            $table->string('stripe_price_id')->unique();
            $table->string('stripe_product_id');
            $table->decimal('unit_amount', 10, 2)->default(0);
            $table->integer('trial_period')->default(0);
            $table->string('currency')->default('eur');
            $table->string('interval');
            $table->decimal('discount_amount', 5, 2)->default(0);
            $table->date('discount_valid_at')->nullable();
            $table->timestamps();

            // Define foreign key constraint
            $table->foreign('package_id')
                ->references('id')
                ->on('packages')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_items');
    }
};
