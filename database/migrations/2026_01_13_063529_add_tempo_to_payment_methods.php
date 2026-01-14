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
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            // PostgreSQL: DROP and recreate CHECK constraint
            DB::statement("ALTER TABLE incomes DROP CONSTRAINT incomes_payment_method_check");
            DB::statement("ALTER TABLE incomes ADD CONSTRAINT incomes_payment_method_check CHECK (payment_method IN ('tunai', 'bank', 'gateway', 'tempo'))");

            DB::statement("ALTER TABLE expenses DROP CONSTRAINT expenses_payment_method_check");
            DB::statement("ALTER TABLE expenses ADD CONSTRAINT expenses_payment_method_check CHECK (payment_method IN ('tunai', 'bank', 'gateway', 'tempo'))");
        } elseif ($driver === 'mysql') {
            // MySQL: Modify ENUM column to add 'tempo'
            DB::statement("ALTER TABLE incomes MODIFY COLUMN payment_method ENUM('tunai', 'bank', 'gateway', 'tempo') NOT NULL");
            DB::statement("ALTER TABLE expenses MODIFY COLUMN payment_method ENUM('tunai', 'bank', 'tempo') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            // Restore original constraints without 'tempo'
            DB::statement("ALTER TABLE incomes DROP CONSTRAINT incomes_payment_method_check");
            DB::statement("ALTER TABLE incomes ADD CONSTRAINT incomes_payment_method_check CHECK (payment_method IN ('tunai', 'bank', 'gateway'))");

            DB::statement("ALTER TABLE expenses DROP CONSTRAINT expenses_payment_method_check");
            DB::statement("ALTER TABLE expenses ADD CONSTRAINT expenses_payment_method_check CHECK (payment_method IN ('tunai', 'bank', 'gateway'))");
        } elseif ($driver === 'mysql') {
            // MySQL: Remove 'tempo' from ENUM
            DB::statement("ALTER TABLE incomes MODIFY COLUMN payment_method ENUM('tunai', 'bank', 'gateway') NOT NULL");
            DB::statement("ALTER TABLE expenses MODIFY COLUMN payment_method ENUM('tunai', 'bank') NOT NULL");
        }
    }
};
