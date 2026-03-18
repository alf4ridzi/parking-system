<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::insert([
            [
                "name" => "admin 1",
                "email" => "admin@gmail.com",
                "password" => bcrypt("admin123")
            ],
            [
                "name" => "officer 1",
                "email" => "officer@gmail.com",
                "password" => bcrypt("officer123")
            ],
            [
                "name" => "owner 1",
                "email" => "owner@gmail.com",
                "password" => bcrypt("owner123")
            ]
        ]);

        $admin = User::where("email", "admin@gmail.com")->firstOrFail();
        $admin->assignRole("admin");

        $officer = User::where("email", "officer@gmail.com")->firstOrFail();
        $officer->assignRole("officer");

        $owner = User::where("email", "owner@gmail.com")->firstOrFail();
        $owner->assignRole("owner");
    }
}
