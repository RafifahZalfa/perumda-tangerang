<?php

namespace Database\Seeders;
use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        Admin::create([
            'name' => 'Admin Utama',
            'email' => 'admin@kantor-tangerang.com',
            'password' => Hash::make('password123'), // Ganti sesuai kebutuhan
        ]);
    }
}
