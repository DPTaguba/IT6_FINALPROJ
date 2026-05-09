<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_orders') || ! Schema::hasColumn('job_orders', 'status')) {
            return;
        }

        $driver = DB::getDriverName();

        DB::table('job_orders')->where('status', 'pending')->update(['status' => 'received']);
        DB::table('job_orders')->where('status', 'confirmed')->update(['status' => 'in_progress']);
        DB::table('job_orders')->where('status', 'cancelled')->update(['status' => 'released']);

        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE job_orders
                MODIFY status ENUM('received', 'in_progress', 'waiting_parts', 'completed', 'released')
                NOT NULL DEFAULT 'received'
            ");
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('job_orders') || ! Schema::hasColumn('job_orders', 'status')) {
            return;
        }

        $driver = DB::getDriverName();

        DB::table('job_orders')->where('status', 'received')->update(['status' => 'pending']);
        DB::table('job_orders')->where('status', 'in_progress')->update(['status' => 'confirmed']);
        DB::table('job_orders')->where('status', 'released')->update(['status' => 'cancelled']);

        if ($driver === 'mysql') {
            DB::statement("
                ALTER TABLE job_orders
                MODIFY status ENUM('pending', 'confirmed', 'completed', 'cancelled')
                NOT NULL DEFAULT 'pending'
            ");
        }
    }
};
