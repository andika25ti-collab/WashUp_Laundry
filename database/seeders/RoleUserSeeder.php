<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use LogicException;

class RoleUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'role' => 'user',
                'username' => config('accounts.customer.username'),
                'password' => config('accounts.customer.password'),
                'name' => 'WashUp Customer',
                'email' => 'customer@washup.local',
                'environment_prefix' => 'CUSTOMER',
            ],
            [
                'role' => 'courier',
                'username' => config('accounts.courier.username'),
                'password' => config('accounts.courier.password'),
                'name' => 'WashUp Kurir',
                'email' => 'courier@washup.local',
                'environment_prefix' => 'COURIER',
            ],
        ];

        foreach ($accounts as $account) {
            if (
                ! is_string($account['username'])
                || trim($account['username']) === ''
                || ! is_string($account['password'])
                || $account['password'] === ''
            ) {
                throw new LogicException(sprintf(
                    'Set %s_USERNAME and %s_PASSWORD in the environment before seeding.',
                    $account['environment_prefix'],
                    $account['environment_prefix'],
                ));
            }

            User::query()->updateOrCreate(
                ['username' => $account['username']],
                [
                    'name' => $account['name'],
                    'email' => $account['email'],
                    'password' => $account['password'],
                    'is_admin' => false,
                    'role' => $account['role'],
                ],
            );
        }
    }
}
