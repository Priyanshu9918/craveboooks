<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => config('cravebooks.admin.email')],
            [
                'name' => config('cravebooks.admin.name'),
                'password' => Hash::make(config('cravebooks.admin.password')),
                'role' => User::ROLE_ADMIN,
            ],
        );
    }
}
