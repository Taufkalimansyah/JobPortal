<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        if (! User::where('email', 'admin@jobportal.com')->exists()) {
            User::create([
                'name'     => 'Super Admin',
                'email'    => 'admin@jobportal.com',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]);
            echo "Admin berhasil dibuat!";
        } else {
            echo "Admin sudah ada, skip.";
        }
    }
}
