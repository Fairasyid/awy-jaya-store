<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'tokobangunanawyjaya@store'],
            [
                'name' => 'Admin Awy Jaya',
                'password' => Hash::make('awyjayaintan1801'),
                'role' => 'admin',
            ]
        );
    }
}
