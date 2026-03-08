<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // <--- ADD THIS LINE
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Optional: Clear existing users to avoid "Duplicate Entry" errors
        Schema::disableForeignKeyConstraints();
        User::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. A user who is ACTIVE (Logged in 2 days ago) [cite: 5]
        User::create([
            'name' => 'Active User',
            'email' => 'rezuanahmmeds@gmail.com',
            'password' => Hash::make('password'),
            'last_login_at' => Carbon::now()->subDays(2),
        ]);

        // 2. A user who is INACTIVE (Logged in 10 days ago) [cite: 5]
        User::create([
            'name' => 'Inactive User',
            'email' => 'rezuan.professional@gmail.com',
            'password' => Hash::make('password'),
            'last_login_at' => Carbon::now()->subDays(10),
        ]);

        // 3. A user who never logged in [cite: 5, 21]
        User::create([
            'name' => 'New User',
            'email' => 'rezuan@revencomm.com',
            'password' => Hash::make('password'),
            'last_login_at' => null,
        ]);
    }
}