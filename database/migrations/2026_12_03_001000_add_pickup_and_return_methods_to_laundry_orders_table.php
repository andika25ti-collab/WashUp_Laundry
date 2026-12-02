<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->string('pickup_method', 30)->default('self_dropoff')->after('address');
            $table->foreignId('pickup_courier_id')->nullable()->after('pickup_method')->constrained('users')->nullOnDelete();
            $table->string('pickup_status', 20)->nullable()->after('pickup_courier_id');
            $table->timestamp('pickup_started_at')->nullable()->after('pickup_status');
            $table->timestamp('picked_up_at')->nullable()->after('pickup_started_at');
            $table->string('return_method', 30)->nullable()->after('picked_up_at');
            $table->index(['pickup_courier_id', 'pickup_status']);
        });
    }

    public function down(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->dropIndex(['pickup_courier_id', 'pickup_status']);
            $table->dropConstrainedForeignId('pickup_courier_id');
            $table->dropColumn([
                'pickup_method',
                'pickup_status',
                'pickup_started_at',
                'picked_up_at',
                'return_method',
            ]);
        });
    }
};
