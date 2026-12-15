<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_closings', function (Blueprint $table) {
            $table->id();
            $table->date('closing_date');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedInteger('paid_transactions')->default(0);
            $table->unsignedInteger('unpaid_transactions')->default(0);
            $table->unsignedInteger('cancelled_transactions')->default(0);
            $table->decimal('gross_sales', 15, 2)->default(0);
            $table->decimal('cash_total', 15, 2)->default(0);
            $table->decimal('non_cash_total', 15, 2)->default(0);
            $table->decimal('physical_cash', 15, 2)->nullable();
            $table->decimal('cash_diff', 15, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->timestamps();

            $table->unique(['closing_date', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_closings');
    }
};