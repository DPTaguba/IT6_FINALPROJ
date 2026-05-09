<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_orders')) {
            return;
        }

        if (! Schema::hasColumn('job_orders', 'appointment_date') || Schema::hasColumn('job_orders', 'job_order_date')) {
            return;
        }

        Schema::table('job_orders', function (Blueprint $table) {
            $table->renameColumn('appointment_date', 'job_order_date');
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('job_orders')) {
            return;
        }

        if (! Schema::hasColumn('job_orders', 'job_order_date') || Schema::hasColumn('job_orders', 'appointment_date')) {
            return;
        }

        Schema::table('job_orders', function (Blueprint $table) {
            $table->renameColumn('job_order_date', 'appointment_date');
        });
    }
};
