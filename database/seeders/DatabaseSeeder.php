<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'hung@game01.local'],
            [
                'name'     => 'hung',
                'password' => 'hung',
                'is_admin' => false,
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@game01.local'],
            [
                'name'     => 'admin',
                'password' => 'admin',
                'is_admin' => true,
            ]
        );
    }
}
