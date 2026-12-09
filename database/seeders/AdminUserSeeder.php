<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@fet.org.bd');
        $password = env('ADMIN_PASSWORD');

        if (! is_string($password) || $password === '') {
            throw new \RuntimeException('Set ADMIN_PASSWORD before running AdminUserSeeder.');
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        if ($user->role !== 'admin') {
            $user->update(['role' => 'admin']);
        }

        $role = Role::firstOrCreate(['name' => 'Super Admin']);
        $user->assignRole($role);

        $this->command->info("Admin user ready: {$email}");
    }
}
