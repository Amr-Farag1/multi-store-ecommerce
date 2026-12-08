<?php

namespace Database\Seeders;

use App\Models\User;
use DB;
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

        // User::create([
        //     'name' => 'Amr',
        //     'email' => 'amr12@yahoo.com',
        //     'password' => Hash::make('password'),
        //     'phone_number' => '01097485892',
        // ]);
        // DB::table('users')->insert([
        //     'name' => 'Amr',
        //     'email' => 'odfaspffm@w',
        //     'password' => Hash::make('password'),
        //     'phone_number' => '010974858972',
        // ]);
    }
}
