<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'customer@perizinanvideo.com'],
            [
                'name' => 'Customer Testing',
                'password' => Hash::make('Customer12345'),
                'role' => 'customer',
            ]
        );
    }
}
