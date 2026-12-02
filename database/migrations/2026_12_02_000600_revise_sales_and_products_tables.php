<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'online_name')) {
                $table->string('online_name', 120)->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'station')) {
                $table->string('station', 30)->default('Checker')->after('category');
            }
        });

        Schema::table('sales', function (Blueprint $table) {
            if (!Schema::hasColumn('sales', 'reference_code')) {
                $table->string('reference_code', 80)->nullable()->after('channel');
            }
            if (!Schema::hasColumn('sales', 'payment_proof')) {
                $table->string('payment_proof', 120)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('sales', 'discount_amount')) {
                $table->decimal('discount_amount', 12, 2)->default(0)->after('total_amount');
            }
        });

        Schema::create('sale_action_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 30); // void | refund | compensation | method_correction
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('proof_code', 120)->nullable();
            $table->text('reason');
            $table->timestamp('acted_at')->useCurrent();
            $table->timestamps();

            $table->index(['sale_id', 'action']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_action_logs');

        Schema::table('sales', function (Blueprint $table) {
            if (Schema::hasColumn('sales', 'discount_amount')) {
                $table->dropColumn('discount_amount');
            }
            if (Schema::hasColumn('sales', 'payment_proof')) {
                $table->dropColumn('payment_proof');
            }
            if (Schema::hasColumn('sales', 'reference_code')) {
                $table->dropColumn('reference_code');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'station')) {
                $table->dropColumn('station');
            }
            if (Schema::hasColumn('products', 'online_name')) {
                $table->dropColumn('online_name');
            }
        });
    }
};