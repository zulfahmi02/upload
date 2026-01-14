<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('receivable_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receivable_id')->constrained('receivables')->onDelete('cascade');
            $table->decimal('amount', 20, 2);
            $table->enum('payment_method', ['tunai', 'bank', 'gateway']);
            $table->unsignedBigInteger('bank_id')->nullable();
            $table->unsignedBigInteger('payment_gateway_id')->nullable();
            $table->string('transaction_number')->nullable()->unique();
            $table->dateTime('transaction_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receivable_payments');
    }
};
