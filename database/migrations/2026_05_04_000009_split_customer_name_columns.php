<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('customers', 'name')) {
            return;
        }

        if (! Schema::hasColumn('customers', 'first_name') || ! Schema::hasColumn('customers', 'last_name')) {
            Schema::table('customers', function (Blueprint $table) {
                if (! Schema::hasColumn('customers', 'first_name')) {
                    $table->string('first_name')->nullable()->after('id');
                }

                if (! Schema::hasColumn('customers', 'last_name')) {
                    $table->string('last_name')->nullable()->after('first_name');
                }
            });
        }

        DB::table('customers')->orderBy('id')->get(['id', 'name'])->each(function ($customer): void {
            $name = trim((string) $customer->name);
            $segments = preg_split('/\s+/', $name, 2) ?: [];

            DB::table('customers')
                ->where('id', $customer->id)
                ->update([
                    'first_name' => $segments[0] ?? '',
                    'last_name' => $segments[1] ?? '',
                ]);
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('name');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('customers', 'name')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->string('name')->nullable()->after('id');
            });
        }

        if (Schema::hasColumn('customers', 'first_name') && Schema::hasColumn('customers', 'last_name')) {
            DB::table('customers')->orderBy('id')->get(['id', 'first_name', 'last_name'])->each(function ($customer): void {
                DB::table('customers')
                    ->where('id', $customer->id)
                    ->update([
                        'name' => trim($customer->first_name . ' ' . $customer->last_name),
                    ]);
            });

            Schema::table('customers', function (Blueprint $table) {
                $table->dropColumn(['first_name', 'last_name']);
            });
        }
    }
};
