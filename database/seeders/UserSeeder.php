<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $users = [
            [
                'first_name'   => 'admin',
                'sure_name'    => 'admin',
                'gender'       => 'male',
                'email'        => 'admin@admin.com',
                'phone_number' => '0123456789',
                'password'     => Hash::make('12345678'),
                'role'         => 'admin',
                'city'         => 'Dhaka',
                'age'          => '26',
            ],
            [
                'first_name'   => 'owner',
                'sure_name'    => 'owner',
                'gender'       => 'male',
                'email'        => 'owner@owner.com',
                'phone_number' => '0987654321',
                'password'     => Hash::make('12345678'),
                'role'         => 'owner',
                'city'         => 'Khulna',
                'age'          => '24',
            ],
            [
                'first_name'   => 'user',
                'sure_name'    => 'user',
                'gender'       => 'male',
                'email'        => 'user@user.com',
                'phone_number' => '0147852369',
                'password'     => Hash::make('12345678'),
                'role'         => 'user',
                'city'         => 'Dhaka',
                'age'          => '26',
            ],
            [
                'first_name'   => 'prity roy',
                'sure_name'    => 'prity',
                'gender'       => 'female',
                'email'        => 'prity@admin.com',
                'phone_number' => '0165847275',
                'password'     => Hash::make('12345678'),
                'role'         => 'user',
                'city'         => 'kolkata',
                'age'          => '25',
            ],
            [
                'first_name'   => 'sahil sheikh',
                'sure_name'    => 'sahil',
                'gender'       => 'male',
                'email'        => 'sahil@admin.com',
                'phone_number' => '0165847285',
                'password'     => Hash::make('12345678'),
                'role'         => 'user',
                'city'         => 'dhaka',
                'age'          => '30',
            ],
            [
                'first_name'   => 'kamir rabbi',
                'sure_name'    => 'kamir',
                'gender'       => 'male',
                'email'        => 'kamir@admin.com',
                'phone_number' => '0165847210',
                'password'     => Hash::make('12345678'),
                'role'         => 'user',
                'city'         => 'chittagong',
                'age'          => '29',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
