<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('workshop.admin_email');
        $admin = User::firstOrNew(['email' => $email]);

        if ($admin->exists) {
            if (! $admin->isAdmin()) {
                throw new RuntimeException('The configured admin email already belongs to a staff user. Choose a different WORKSHOP_ADMIN_EMAIL.');
            }

            return;
        }

        $password = config('workshop.admin_password');
        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set WORKSHOP_ADMIN_PASSWORD before running AdminSeeder.');
        }

        $admin->name = 'Institute Administrator';
        $admin->role = 'admin';
        $admin->password = $password; // The User model applies the hashed cast.
        $admin->save();
    }
}
