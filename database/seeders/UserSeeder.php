<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Test accounts (password for all: "password")
        $fixed = [
            ['Admin User', 'admin@library.test', 'admin', null],
            ['Layla Librarian', 'librarian@library.test', 'librarian', null],
            ['Omar Member', 'member@library.test', 'member', 'M0000001'],
        ];

        foreach ($fixed as [$name, $email, $role, $membership]) {
            User::create([
                'name' => $name, 'email' => $email, 'password' => 'password',
                'role' => $role, 'membership_number' => $membership,
                'phone' => '05'.random_int(10000000, 99999999),
            ]);
        }

        $names = [
            'Ahmed Alharbi', 'Sara Alghamdi', 'Khalid Alzahrani', 'Noura Alotaibi',
            'Yousef Almalki', 'Reem Alsulami', 'Fahad Alshehri', 'Huda Alqahtani',
            'Majed Aljohani', 'Lina Alruwaili', 'Abdullah Alyami', 'Maha Alanazi',
        ];

        foreach ($names as $i => $name) {
            User::create([
                'name' => $name,
                'email' => 'member'.($i + 2).'@library.test',
                'password' => 'password',
                'role' => 'member',
                'membership_number' => sprintf('M%07d', $i + 2),
                'phone' => '05'.random_int(10000000, 99999999),
            ]);
        }
    }
}
