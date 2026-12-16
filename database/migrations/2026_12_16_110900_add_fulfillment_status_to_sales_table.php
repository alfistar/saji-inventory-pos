<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('fulfillment_status', 30)
                ->default('checker')
                ->after('payment_status');
            $table->timestamp('fulfillment_updated_at')
                ->nullable()
                ->after('fulfillment_status');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['fulfillment_status', 'fulfillment_updated_at']);
        });
    }
};