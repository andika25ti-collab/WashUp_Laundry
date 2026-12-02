<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->timestamp('pickup_arrived_at')->nullable()->after('picked_up_at');
        });

        DB::table('laundry_orders')
            ->where('pickup_status', 'collected')
            ->update(['pickup_status' => 'returning']);
    }

    public function down(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->dropColumn('pickup_arrived_at');
        });
    }
};
