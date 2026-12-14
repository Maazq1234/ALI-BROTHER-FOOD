<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

/** Creates the admin from ADMIN_EMAIL / ADMIN_PASSWORD only if that email has no account. Never changes or deletes an existing account. */
class EnsureAdmin extends Command
{
    protected $signature = 'abf:ensure-admin';
    protected $description = 'Create the admin user from env if missing (idempotent, non-destructive)';

    public function handle(): int
    {
        $email = env('ADMIN_EMAIL'); $pass = env('ADMIN_PASSWORD');
        if (!$email || !$pass || strlen($pass) < 12) { $this->warn('ADMIN_EMAIL / ADMIN_PASSWORD (12+ chars) not set; skipped.'); return self::SUCCESS; }
        if (User::where('email', $email)->exists()) { $this->info('Admin account already exists; left untouched.'); return self::SUCCESS; }
        User::forceCreate(['name' => 'Administrator', 'email' => $email, 'password' => Hash::make($pass), 'role' => 'admin', 'email_verified_at' => now()]);
        $this->info("Admin created: $email");
        return self::SUCCESS;
    }
}
