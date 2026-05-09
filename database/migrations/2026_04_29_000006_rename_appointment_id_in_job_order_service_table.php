<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('job_order_service')) {
            return;
        }

        if (! Schema::hasColumn('job_order_service', 'appointment_id') || Schema::hasColumn('job_order_service', 'job_order_id')) {
            return;
        }

        if (DB::getDriverName() !== 'sqlite') {
            $foreignKey = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'job_order_service')
                ->where('COLUMN_NAME', 'appointment_id')
                ->whereNotNull('REFERENCED_TABLE_NAME')
                ->value('CONSTRAINT_NAME');

            if ($foreignKey) {
                Schema::table('job_order_service', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey);
                });
            }
        }

        Schema::table('job_order_service', function (Blueprint $table) {
            $table->renameColumn('appointment_id', 'job_order_id');
        });

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('job_order_service', function (Blueprint $table) {
                $table->foreign('job_order_id')
                    ->references('id')
                    ->on('job_orders')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('job_order_service')) {
            return;
        }

        if (! Schema::hasColumn('job_order_service', 'job_order_id') || Schema::hasColumn('job_order_service', 'appointment_id')) {
            return;
        }

        if (DB::getDriverName() !== 'sqlite') {
            $foreignKey = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->where('TABLE_SCHEMA', DB::getDatabaseName())
                ->where('TABLE_NAME', 'job_order_service')
                ->where('COLUMN_NAME', 'job_order_id')
                ->whereNotNull('REFERENCED_TABLE_NAME')
                ->value('CONSTRAINT_NAME');

            if ($foreignKey) {
                Schema::table('job_order_service', function (Blueprint $table) use ($foreignKey) {
                    $table->dropForeign($foreignKey);
                });
            }
        }

        Schema::table('job_order_service', function (Blueprint $table) {
            $table->renameColumn('job_order_id', 'appointment_id');
        });

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('job_order_service', function (Blueprint $table) {
                $table->foreign('appointment_id')
                    ->references('id')
                    ->on('job_orders')
                    ->cascadeOnDelete();
            });
        }
    }
};
