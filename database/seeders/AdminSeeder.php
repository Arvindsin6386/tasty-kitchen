<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Creates a default admin account if one doesn't already
     * exist. Safe to run on every deploy — won't create
     * duplicates because it checks the email first.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'anujreoti7398@gmail.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('admin123'),
                'role'     => 'admin',
            ]
        );
    }
}