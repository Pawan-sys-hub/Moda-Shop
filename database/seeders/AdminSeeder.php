<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'MODA Admin',
            'email'    => 'admin@modashop.com',
            'password' => Hash::make('Admin@123'),
            'role'     => 'admin',
            'phone'    => '9800000000',
            'address'  => 'Kathmandu, Nepal',
        ]);
    }
}
