<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('customers')) {
            Schema::create('customers', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('zalo_phone', 50)->nullable()->index();
                $table->text('note')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->index('name');
            });
        }

        if (! Schema::hasColumn('orders', 'customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->foreignId('customer_id')
                    ->nullable()
                    ->after('code')
                    ->constrained('customers')
                    ->nullOnDelete();
            });
        }

        // Safely backfill existing orders into customers without modifying or losing any order data
        $existingOrders = DB::table('orders')
            ->whereNull('customer_id')
            ->orderBy('id', 'asc')
            ->get(['id', 'customer_name', 'customer_zalo', 'created_at']);

        $byPhone = [];
        $byName = [];
        $now = now();

        foreach ($existingOrders as $order) {
            $name = trim((string) ($order->customer_name ?? ''));
            if ($name === '') {
                $name = 'Khách hàng #'.$order->id;
            }

            $zalo = trim((string) ($order->customer_zalo ?? ''));
            if ($zalo === 'Ghi chú trực tiếp') {
                $zalo = '';
            }

            $phoneDigits = preg_replace('/[^0-9]/', '', $zalo) ?? '';
            $phoneKey = strlen($phoneDigits) >= 7 ? $phoneDigits : '';
            $nameKey = mb_strtolower($name, 'UTF-8');

            $customerId = null;

            if ($phoneKey !== '' && isset($byPhone[$phoneKey])) {
                $customerId = $byPhone[$phoneKey];
            } elseif ($phoneKey === '' && isset($byName[$nameKey])) {
                $customerId = $byName[$nameKey];
            } else {
                $customerId = DB::table('customers')->insertGetId([
                    'name' => $name,
                    'zalo_phone' => $zalo !== '' ? $zalo : null,
                    'note' => null,
                    'created_at' => $order->created_at ?? $now,
                    'updated_at' => $now,
                ]);

                if ($phoneKey !== '') {
                    $byPhone[$phoneKey] = $customerId;
                }
                if (! isset($byName[$nameKey])) {
                    $byName[$nameKey] = $customerId;
                }
            }

            DB::table('orders')
                ->where('id', $order->id)
                ->update(['customer_id' => $customerId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('orders', 'customer_id')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropConstrainedForeignId('customer_id');
            });
        }

        Schema::dropIfExists('customers');
    }
};
