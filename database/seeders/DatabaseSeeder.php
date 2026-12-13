<?php

namespace Database\Seeders;

use App\Models\KamarHotel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun login admin  ->  username: admin   password: admin12345
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Admin.hotel',
                'email'    => 'admin@hotel.test',
                'password' => Hash::make('admin12345'),
            ]
        );

        // Data kamar 
        if (KamarHotel::count() === 0) {
            $data = [
                ['Standard Room',      450000,  'AC, TV, WiFi, Kamar Mandi Dalam',                                  'Tersedia',  2, 'standard-room.jpg'],
                ['Superior Room',      550000,  'AC, TV LED, WiFi, Water Heater, Sarapan',                          'Tersedia',  2, 'superior-room.jpg'],
                ['Deluxe Room',        750000,  'AC, Smart TV, WiFi, Bathtub, Minibar, Sarapan',                    'Terisi',    3, 'deluxe-room.jpg'],
                ['Family Room',        950000,  'AC, 2 Kasur Besar, Smart TV, WiFi, Sarapan, Sofa',                'Tersedia',  4, 'family-room.jpg'],
                ['Executive Suite',    2500000, 'AC, Smart TV, WiFi, Bathtub, Ruang Tamu, Minibar, Sarapan',       'Perawatan', 4, 'executive-room.jpg'],
                ['Presidential Suite', 5000000, 'AC, Smart TV, WiFi, Jacuzzi, Ruang Tamu, Dapur, Butler, Sarapan', 'Tersedia',  6, 'presidential-room.jpg'],
            ];

            foreach ($data as [$tipe, $harga, $fasilitas, $status, $kapasitas, $foto]) {
                KamarHotel::create([
                    'gambar'          => 'images/kamar/' . $foto,
                    'tipe_kamar'      => $tipe,
                    'deskripsi'       => "Nikmati menginap di {$tipe} yang bersih, nyaman, dan tenang. Cocok untuk {$kapasitas} orang dengan fasilitas lengkap untuk menunjang kebutuhan Anda selama berada di hotel kami.",
                    'harga_per_malam' => $harga,
                    'fasilitas'       => $fasilitas,
                    'status'          => $status,
                    'kapasitas_orang' => $kapasitas,
                ]);
            }
        }
    }
}