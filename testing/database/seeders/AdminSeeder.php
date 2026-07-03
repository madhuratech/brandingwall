<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::create([
            'name' => 'R. Aravindan',
            'email' => 'ramaravind000@gmail.com',
            'phone_number' => '9600379023',
            'password' => Hash::make('Brand@2022'),
        ]);
    }
}
