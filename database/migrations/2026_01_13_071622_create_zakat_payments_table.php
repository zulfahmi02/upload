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
        Schema::create('zakat_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->year('year');
            $table->decimal('penghasilan_bersih', 20, 2);
            $table->decimal('amount', 20, 2);
            $table->enum('payment_method', ['tunai', 'bank', 'gateway']);
            $table->foreignId('bank_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_gateway_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('expense_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('status', ['dibayar', 'belum_dibayar'])->default('dibayar');
            $table->text('notes')->nullable();
            $table->date('payment_date');
            $table->timestamps();

            $table->index(['user_id', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_payments');
    }
};
