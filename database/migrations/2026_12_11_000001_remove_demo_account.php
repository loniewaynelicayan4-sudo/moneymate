<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Remove the seeded demo account (demo@moneymate.test) and all of its
     * data so it cannot be used on the deployed site.
     */
    public function up(): void
    {
        $userId = DB::table('users')
            ->where('email', 'demo@moneymate.test')
            ->value('id');

        if ($userId === null) {
            return;
        }

        DB::table('notifications')
            ->where('notifiable_type', 'App\\Models\\User')
            ->where('notifiable_id', $userId)
            ->delete();

        DB::table('users')->where('id', $userId)->delete();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The demo account is intentionally not restored.
    }
};
