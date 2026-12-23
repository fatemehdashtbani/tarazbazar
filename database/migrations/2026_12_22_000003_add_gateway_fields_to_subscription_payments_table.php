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
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->change();
            $table->string('status')->default('paid')->after('store_id');
            $table->string('gateway')->nullable()->after('status');
            $table->string('authority')->nullable()->after('gateway');
            $table->string('reference_id')->nullable()->after('authority');
            $table->index('authority');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_payments', function (Blueprint $table) {
            $table->dropIndex(['authority']);
            $table->dropColumn(['status', 'gateway', 'authority', 'reference_id']);
            $table->timestamp('paid_at')->nullable(false)->change();
        });
    }
};
