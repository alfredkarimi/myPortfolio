<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@mugoalfred.dev'],
            [
                'name' => 'Mugo Alfred Karimi',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        $this->call(PortfolioSeeder::class);
    }
}
