<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->foreignId('courier_id')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->string('delivery_status', 20)->nullable()->after('status');
            $table->timestamp('delivery_started_at')->nullable()->after('delivery_status');
            $table->timestamp('delivered_at')->nullable()->after('delivery_started_at');
            $table->index(['courier_id', 'delivery_status']);
        });
    }

    public function down(): void
    {
        Schema::table('laundry_orders', function (Blueprint $table) {
            $table->dropIndex(['courier_id', 'delivery_status']);
            $table->dropConstrainedForeignId('courier_id');
            $table->dropColumn(['delivery_status', 'delivery_started_at', 'delivered_at']);
        });
    }
};
