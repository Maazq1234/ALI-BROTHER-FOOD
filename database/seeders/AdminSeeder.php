<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Reads ADMIN_EMAIL / ADMIN_PASSWORD from .env. Refuses weak or missing values; nothing is hardcoded. */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL'); $pass = env('ADMIN_PASSWORD');
        if (!$email || !$pass || strlen($pass) < 12) { $this->command->error('Set ADMIN_EMAIL and ADMIN_PASSWORD (12+ chars) in .env first.'); return; }
        $u = User::firstOrNew(['email' => $email]);
        $u->forceFill(['name' => 'Administrator', 'password' => Hash::make($pass), 'role' => 'admin', 'email_verified_at' => now()])->save();
        $this->command->info("Admin ready: $email");
    }
}
