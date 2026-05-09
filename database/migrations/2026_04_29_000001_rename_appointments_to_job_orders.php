<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('appointments')) {
            Schema::rename('appointments', 'job_orders');
        }

        if (Schema::hasTable('appointment_service')) {
            Schema::rename('appointment_service', 'job_order_service');
        }

        Schema::table('job_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('job_orders', 'reference_number')) {
                $table->string('reference_number')->nullable()->after('id');
            }

            if (! Schema::hasColumn('job_orders', 'problem_description')) {
                $table->text('problem_description')->nullable()->after('status');
            }

            if (! Schema::hasColumn('job_orders', 'labor_total')) {
                $table->decimal('labor_total', 10, 2)->default(0)->after('notes');
            }

            if (! Schema::hasColumn('job_orders', 'parts_total')) {
                $table->decimal('parts_total', 10, 2)->default(0)->after('labor_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            foreach (['reference_number', 'problem_description', 'labor_total', 'parts_total'] as $column) {
                if (Schema::hasColumn('job_orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        if (Schema::hasTable('job_order_service')) {
            Schema::rename('job_order_service', 'appointment_service');
        }

        if (Schema::hasTable('job_orders')) {
            Schema::rename('job_orders', 'appointments');
        }
    }
};
