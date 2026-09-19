<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->create([
            'name' => 'John doe',
            'email' => 'johndoe@gmail.com',
            'password' => '#password-johndoe'
        ]);

        User::query()->create([
            'name' => 'Maria doe',
            'email' => 'mariadoe@gmail.com',
            'password' => '#password-mariadoe'
        ]);
    }
}
