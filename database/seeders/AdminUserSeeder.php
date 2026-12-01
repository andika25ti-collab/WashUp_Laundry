<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (! is_string($username) || trim($username) === '' || ! is_string($password) || $password === '') {
            throw new LogicException('Set ADMIN_USERNAME and ADMIN_PASSWORD in the environment before seeding.');
        }

        User::query()->updateOrCreate(
            ['username' => $username],
            [
                'name' => 'Admin WashUp',
                'email' => 'admin@washup.local',
                'password' => $password,
                'is_admin' => true,
                'role' => 'admin',
            ],
        );
    }
}
