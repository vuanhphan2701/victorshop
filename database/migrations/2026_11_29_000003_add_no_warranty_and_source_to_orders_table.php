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
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'no_warranty')) {
                $table->boolean('no_warranty')->default(false)->after('expires_at');
            }
            if (! Schema::hasColumn('orders', 'source')) {
                $table->string('source', 100)->nullable()->after('no_warranty')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'source')) {
                $table->dropColumn('source');
            }
            if (Schema::hasColumn('orders', 'no_warranty')) {
                $table->dropColumn('no_warranty');
            }
        });
    }
};
