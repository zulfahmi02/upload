<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add indexes to incomes table
        Schema::table('incomes', function (Blueprint $table) {
            $table->index('transaction_date');
            $table->index('collector_id');
        });

        // Add indexes to expenses table
        Schema::table('expenses', function (Blueprint $table) {
            $table->index('transaction_date');
            $table->index('category');
        });

        // Add indexes to banks table
        Schema::table('banks', function (Blueprint $table) {
            $table->index('status');
        });

        // Add indexes to collectors table
        Schema::table('collectors', function (Blueprint $table) {
            $table->index('status');
        });

        // Add indexes to debts table
        Schema::table('debts', function (Blueprint $table) {
            $table->index('status');
        });

        // Add indexes to receivables table
        Schema::table('receivables', function (Blueprint $table) {
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::table('incomes', function (Blueprint $table) {
            $table->dropIndex(['transaction_date']);
            $table->dropIndex(['collector_id']);
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->dropIndex(['transaction_date']);
            $table->dropIndex(['category']);
        });

        Schema::table('banks', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('collectors', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('debts', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('receivables', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });
    }
};
