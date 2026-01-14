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
        // Add composite index on incomes for faster payment_method queries
        Schema::table('incomes', function (Blueprint $table) {
            $table->index('payment_method');
            $table->index(['transaction_date', 'payment_method']);
        });

        // Add composite index on expenses for faster payment_method queries
        Schema::table('expenses', function (Blueprint $table) {
            $table->index('payment_method');
            $table->index(['transaction_date', 'payment_method']);
        });

        // Add indexes to settlements table for faster queries
        Schema::table('settlements', function (Blueprint $table) {
            $table->index('type');
            $table->index('transaction_date');
        });

        // Add index to payment_gateways for status queries
        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['transaction_date', 'payment_method']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex(['payment_method']);
            $table->dropIndex(['transaction_date', 'payment_method']);
        });

        Schema::table('settlements', function (Blueprint $table) {
            $table->dropIndex(['type']);
            $table->dropIndex(['transaction_date']);
        });

        Schema::table('payment_gateways', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
