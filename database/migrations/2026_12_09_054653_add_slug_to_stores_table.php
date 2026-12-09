<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
        });

        $usedSlugs = [];

        foreach (DB::table('stores')->select('id', 'name')->orderBy('id')->get() as $store) {
            $base = Str::slug($store->name) ?: 'store';
            $slug = $base;
            $suffix = 2;

            while (in_array($slug, $usedSlugs, true) || DB::table('stores')->where('slug', $slug)->exists()) {
                $slug = $base.'-'.$suffix++;
            }

            $usedSlugs[] = $slug;

            DB::table('stores')->where('id', $store->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
