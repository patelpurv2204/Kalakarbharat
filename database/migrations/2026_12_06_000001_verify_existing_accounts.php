<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Accounts that existed before email verification was introduced are
     * treated as verified, so nobody is locked out of work already in flight.
     * New sign-ups must confirm their address.
     */
    public function up(): void
    {
        DB::table('users')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);
    }

    public function down(): void
    {
        // Verification history cannot be reconstructed; nothing to undo.
    }
};
