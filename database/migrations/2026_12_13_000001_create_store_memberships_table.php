<?php

use App\Enums\StoreRole;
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
        Schema::create('store_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default(StoreRole::Manager->value);
            $table->timestamps();

            $table->unique(['store_id', 'user_id']);
        });

        // Every existing seller becomes the owner of their current store (ACL-005).
        $now = now();

        DB::table('users')
            ->whereNotNull('store_id')
            ->orderBy('id')
            ->get(['id', 'store_id'])
            ->each(function (object $user) use ($now): void {
                DB::table('store_memberships')->insertOrIgnore([
                    'store_id' => $user->store_id,
                    'user_id' => $user->id,
                    'role' => StoreRole::Owner->value,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_memberships');
    }
};
