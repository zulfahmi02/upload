<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            // Add payment_gateway_id column
            $table->unsignedBigInteger('payment_gateway_id')->nullable()->after('bank_id');
            $table->foreign('payment_gateway_id')->references('id')->on('payment_gateways')->onDelete('set null');

            // Update payment_method enum to include gateway
            $table->string('payment_method')->change();
        });

        // Update existing records to ensure compatibility
        DB::statement("ALTER TABLE expenses DROP CONSTRAINT IF EXISTS expenses_payment_method_check");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['payment_gateway_id']);
            $table->dropColumn('payment_gateway_id');
        });
    }
};
