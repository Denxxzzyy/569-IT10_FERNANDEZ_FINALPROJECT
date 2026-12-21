<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $duplicateEmails = DB::table('users')
            ->selectRaw('LOWER(TRIM(email)) as normalized_email')
            ->groupByRaw('LOWER(TRIM(email))')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if ($duplicateEmails) {
            throw new RuntimeException('Resolve duplicate email addresses before normalizing user accounts.');
        }

        DB::table('users')->update(['email' => DB::raw('LOWER(TRIM(email))')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The normalized email addresses are retained.
    }
};
