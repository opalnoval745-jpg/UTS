<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal untuk demonstrasi aplikasi.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Nopal Aditya',
                'email' => 'nopal@example.com',
                'biodata' => [
                    'nim' => '22010001',
                    'nama_lengkap' => 'Nopal Aditya',
                    'program_studi' => 'TI',
                    'jenis_kelamin' => 'L',
                    'tanggal_lahir' => '2003-05-14',
                    'no_hp' => '081234567890',
                    'alamat' => 'Jl. Merdeka No. 10, Bandung, Jawa Barat',
                ],
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@example.com',
                'biodata' => [
                    'nim' => '22010002',
                    'nama_lengkap' => 'Siti Rahmawati',
                    'program_studi' => 'SI',
                    'jenis_kelamin' => 'P',
                    'tanggal_lahir' => '2004-02-21',
                    'no_hp' => '081298765432',
                    'alamat' => 'Jl. Melati No. 8, Jakarta Selatan, DKI Jakarta',
                ],
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'biodata' => [
                    'nim' => '22010003',
                    'nama_lengkap' => 'Budi Santoso',
                    'program_studi' => 'MI',
                    'jenis_kelamin' => 'L',
                    'tanggal_lahir' => '2003-09-09',
                    'no_hp' => '081377788899',
                    'alamat' => 'Jl. Diponegoro No. 27, Semarang, Jawa Tengah',
                ],
            ],
        ];

        foreach ($users as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            Biodata::updateOrCreate(
                ['nim' => $data['biodata']['nim']],
                $data['biodata'] + ['user_id' => $user->id]
            );
        }
    }
}
