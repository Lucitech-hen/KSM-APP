<?php

namespace Database\Seeders;

use App\Models\DashboardCard;
use App\Models\DashboardContact;
use App\Models\DashboardService;
use App\Models\DashboardTransaction;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Robin Tabelling',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
            ],
        );

        $user = User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Camilla Marthin',
                'password' => Hash::make('password'),
                'role' => User::ROLE_USER,
            ],
        );

        DashboardCard::query()->updateOrCreate(
            ['user_id' => $user->id, 'last_four' => '3846'],
            [
                'holder_name' => 'Andreas Antonsen',
                'brand' => 'KSM Black',
                'balance' => 784.00,
                'accent_color' => '#aef1d2',
                'status' => 'active',
            ],
        );

        collect([
            ['Transport', 'transport', 'car-front', 'Daily travel and commute payments'],
            ['Insurance', 'insurance', 'shield-check', 'Policy payments and renewals'],
            ['Electricity', 'electricity', 'lightning-charge', 'Utility bill payments'],
            ['Internet', 'internet', 'broadcast-pin', 'Broadband and data subscriptions'],
            ['Taxes', 'taxes', 'patch-check', 'Government and municipal payments'],
            ['Transfer', 'transfer', 'credit-card', 'Wallet and bank transfers'],
        ])->each(fn (array $service) => DashboardService::query()->updateOrCreate(
            ['slug' => $service[1]],
            [
                'name' => $service[0],
                'icon_key' => $service[2],
                'description' => $service[3],
                'is_active' => true,
            ],
        ));

        collect([
            ['MLBB Diamond', 'Games', 'controller', 238, '2022-06-22'],
            ['Grocery Shop', 'Shopping', 'cart', 238, '2022-06-22'],
            ['Office Electricity', 'Utilities', 'lightning-charge', 238, '2022-06-22'],
            ['FWD Insurance', 'Insurance', 'shield-check', 238, '2022-06-22'],
            ['2022 Taxes', 'Taxes', 'patch-check', 238, '2022-06-22'],
        ])->each(fn (array $transaction) => DashboardTransaction::query()->updateOrCreate(
            ['user_id' => $user->id, 'title' => $transaction[0]],
            [
                'category' => $transaction[1],
                'icon_key' => $transaction[2],
                'amount' => $transaction[3],
                'transaction_date' => $transaction[4],
                'direction' => 'debit',
            ],
        ));

        collect([
            ['Camilla Marthin', 'CM', '@camilla', '#d6d6d6'],
            ['Kim Jones', 'KJ', '@kim', '#cfcfcf'],
            ['Robin Tabelling', 'RT', '@robin', '#d7d7d7'],
            ['Nora Finance', 'NF', '@nora', '#d3d3d3'],
            ['Theo Miles', 'TM', '@theo', '#d8d8d8'],
        ])->each(fn (array $contact) => DashboardContact::query()->updateOrCreate(
            ['user_id' => $user->id, 'handle' => $contact[2]],
            [
                'name' => $contact[0],
                'initials' => $contact[1],
                'avatar_color' => $contact[3],
            ],
        ));

        $admin->dashboardCards()->firstOrCreate(
            ['last_four' => '8842'],
            [
                'holder_name' => $admin->name,
                'brand' => 'KSM Admin',
                'balance' => 1087.00,
                'accent_color' => '#d6b4ff',
                'status' => 'active',
            ],
        );
    }
}
