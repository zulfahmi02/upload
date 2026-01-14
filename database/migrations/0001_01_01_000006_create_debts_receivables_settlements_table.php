<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->string('creditor_name');
            $table->string('category');
            $table->decimal('total_amount', 20, 2);
            $table->decimal('paid_amount', 20, 2)->default(0);
            $table->date('due_date');
            $table->enum('status', ['aktif', 'lunas', 'jatuh_tempo'])->default('aktif');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('receivables', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('phone', 20)->nullable();
            $table->string('category');
            $table->decimal('total_amount', 20, 2);
            $table->decimal('paid_amount', 20, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->enum('status', ['aktif', 'lunas', 'jatuh_tempo'])->default('aktif');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('settlements', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['tunai-to-bank', 'bank-to-tunai']);
            $table->string('from_source');
            $table->string('to_destination');
            $table->foreignId('bank_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 20, 2);
            $table->string('transaction_number')->unique();
            $table->date('transaction_date');
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('completed');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settlements');
        Schema::dropIfExists('receivables');
        Schema::dropIfExists('debts');
    }
};
