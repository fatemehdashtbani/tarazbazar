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
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->string('tracking_code')->nullable()->unique()->after('id');
        });

        DB::table('support_tickets')->orderBy('id')->get(['id'])->each(function (object $ticket): void {
            do {
                $code = strtoupper(Str::random(8));
            } while (DB::table('support_tickets')->where('tracking_code', $code)->exists());

            DB::table('support_tickets')->where('id', $ticket->id)->update(['tracking_code' => $code]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropUnique(['tracking_code']);
            $table->dropColumn('tracking_code');
        });
    }
};
