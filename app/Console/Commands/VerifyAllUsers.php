<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class VerifyAllUsers extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verify:all-users';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set email_verified_at = now() for all users where it is null (one-time email verification fix)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting email verification fix for all users...');

        $updated = DB::table('usuarios')
            ->whereNull('email_verified_at')
            ->update(['email_verified_at' => now()]);

        $this->info("Updated {$updated} users with email_verified_at = now()");

        $totalUsers = User::count();
        $verifiedUsers = User::whereNotNull('email_verified_at')->count();

        $this->info("Total users: {$totalUsers}");
        $this->info("Verified users: {$verifiedUsers}");

        $this->info('Email verification fix completed!');
        
        return self::SUCCESS;
    }
}

