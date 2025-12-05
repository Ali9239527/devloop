<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'user']);
        $admin=User::create([
            'name'=>'Admin',
            'user_name'=>'admin',
            'email'=>'admin@gmail.com',
            'password'=>Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        $user=User::create([
            'name'=>'User',
            'user_name'=>'alihasnain',
            'email'=>'user@gmail.com',
            'password'=>Hash::make('password'),
        ]);
        $user->assignRole('user');


    }
}