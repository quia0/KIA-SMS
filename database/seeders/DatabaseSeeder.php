<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@scholarshipsys.com'],
            [
                'name'     => 'System Administrator',
                'password' => Hash::make('Admin@1234'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'student@demo.com'],
            [
                'name'           => 'Juan Dela Cruz',
                'password'       => Hash::make('Password@1234'),
                'role'           => 'student',
                'school'         => 'University of the Philippines',
                'course'         => 'BSIT',
                'contact_number' => '09171234567',
                'year_level'     => 2,
                'gpa'            => 1.50,
            ]
        );
    }
}
