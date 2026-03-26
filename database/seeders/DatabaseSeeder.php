<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Admin;
use App\Models\User;
use App\Models\Configer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call([
        //     SliderSeeder::class,
        // ]);

        // User::create([
        //     'name' => 'User name',
        //     'phone' => '01777608508',
        //     'email' => 'user@gmail.com',
        //     'password' => Hash::make('user111'),
        //     'is_verified' => 0
        // ]);

        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'role' => 'Admin',
            'password' => Hash::make('admin111')
        ]);

        Configer::create([
            'name' => 'HA-Sourcing',
            'contact_email' => 'info@hasourcing.com.bd',
            'contact_num' => '01777608508',
        ]);


    }
}
