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
        Schema::table('stores', function (Blueprint $table) {
            $table->timestamp('pro_expiry_warned_at')->nullable()->after('pro_expires_at');
        });

        Schema::create('plan_price_histories', function (Blueprint $table) {
            $table->id();
            $table->string('plan')->default('pro');
            $table->unsignedBigInteger('old_price_rial');
            $table->unsignedBigInteger('new_price_rial');
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_price_histories');

        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn('pro_expiry_warned_at');
        });
    }
};
