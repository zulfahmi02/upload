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
        Schema::table('debts', function (Blueprint $table) {
            $table->enum('payment_method', ['tunai', 'bank', 'gateway'])->nullable()->after('total_amount');
            $table->unsignedBigInteger('bank_id')->nullable()->after('payment_method');
            $table->unsignedBigInteger('payment_gateway_id')->nullable()->after('bank_id');

            // Add foreign key constraints
            $table->foreign('bank_id')->references('id')->on('banks')->onDelete('set null');
            $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('debts', function (Blueprint $table) {
            $table->dropForeign(['bank_id']);
            $table->dropForeign(['payment_gateway_id']);
            $table->dropColumn(['payment_method', 'bank_id', 'payment_gateway_id']);
        });
    }
};
