<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create(
            [
                'name' => 'Nelson Javier',
                'last_name' => 'Choque Mamani',
                'phone' => '67130896',
                'username' => 'nelson',
                'email' => 'la.tienda.electrodomesticos@gmail.com',
                'password' => Hash::make('1234'),
                'role' => 'system',
                'salary_type' => 'none',
                'salary_amount' => null,
            ]
        );

        User::create([
            'name' => 'Admin',
            'last_name' => 'Admin',
            'phone' => '12345678',
            'username' => 'admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('1234'),
            'role' => 'admin',
            'salary_type' => 'monthly',
            'salary_amount' => 1000,
        ]);

        User::create([
            'name' => 'seller',
            'last_name' => 'seller',
            'phone' => '12345678',
            'username' => 'seller',
            'email' => 'seller@example.com',
            'password' => Hash::make('1234'),
            'role' => 'seller',
            'salary_type' => 'monthly',
            'salary_amount' => 1000,
        ]);

        User::create([
            'name' => 'Test',
            'last_name' => 'test',
            'phone' => '00000000',
            'username' => 'test',
            'email' => 'test@exameple.com',
            'status' => 0,
            'password' => Hash::make('1234'),
            'role' => 'seller',
            'salary_type' => 'monthly',
            'salary_amount' => 1000,
        ]);
    }
}
