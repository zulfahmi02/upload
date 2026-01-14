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
        // Check if database driver is PostgreSQL or MySQL
        $driver = DB::getDriverName();

        if ($driver === 'pgsql') {
            // For PostgreSQL, alter the column type to use a string
            DB::statement("ALTER TABLE incomes ALTER COLUMN payment_method TYPE VARCHAR(50)");
            DB::statement("ALTER TABLE incomes ALTER COLUMN payment_method DROP DEFAULT");
            DB::statement("ALTER TABLE expenses ALTER COLUMN payment_method TYPE VARCHAR(50)");
            DB::statement("ALTER TABLE expenses ALTER COLUMN payment_method DROP DEFAULT");
        } elseif ($driver === 'mysql') {
            // For MySQL, modify the enum to add 'tempo'
            DB::statement("ALTER TABLE incomes MODIFY COLUMN payment_method VARCHAR(50)");
            DB::statement("ALTER TABLE expenses MODIFY COLUMN payment_method VARCHAR(50)");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse is complex, leaving as-is since we're expanding not restricting
    }
};
