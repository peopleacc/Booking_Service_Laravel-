<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Mekanik;
use App\Models\Pegawai;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample customer
        Customer::create([
            'nama_customer' => 'John Doe',
            'email' => 'customer@gmail.com',
            'password_customer' => Hash::make('Customer123'),
            'no_telepon' => '081234567890',
        ]);

        Customer::create([
            'nama_customer' => 'Jane Smith',
            'email' => 'jane@gmail.com',
            'password_customer' => Hash::make('Jane1234'),
            'no_telepon' => '087654321098',
        ]);

        // Create sample pegawai/admin
        Pegawai::create([
            'id_pegawai' => 'ADM01',
            'nama' => 'Admin Utama',
            'email' => 'admin@test.com',
            'password_pegawai' => Hash::make('Admin123'),
            'no_telepon' => '081380849649',
        ]);

        // Create sample mekanik
        $mekanik = [
            ['id_mekanik' => 'M01', 'nama' => 'Rizky', 'status_hadir' => 'aktif', 'no_telepon' => '081234567890'],
            ['id_mekanik' => 'M02', 'nama' => 'Andi', 'status_hadir' => 'aktif', 'no_telepon' => '085678912345'],
            ['id_mekanik' => 'M03', 'nama' => 'Siska', 'status_hadir' => 'aktif', 'no_telepon' => '087812345678'],
            ['id_mekanik' => 'M04', 'nama' => 'Bagus', 'status_hadir' => 'aktif', 'no_telepon' => '082134567890'],
            ['id_mekanik' => 'M05', 'nama' => 'Wahyu', 'status_hadir' => 'tidak hadir', 'no_telepon' => '081390876543'],
        ];

        foreach ($mekanik as $m) {
            Mekanik::create($m);
        }

        // Create sample services
        $services = [
            ['id_service' => 'SRV001', 'jenis_service' => 'Ganti Oli', 'harga' => 65000],
            ['id_service' => 'SRV002', 'jenis_service' => 'Service Rem', 'harga' => 95000],
            ['id_service' => 'SRV003', 'jenis_service' => 'Tune Up', 'harga' => 150000],
            ['id_service' => 'SRV004', 'jenis_service' => 'Ganti Ban', 'harga' => 225000],
            ['id_service' => 'SRV005', 'jenis_service' => 'Cuci Motor', 'harga' => 25000],
            ['id_service' => 'SRV006', 'jenis_service' => 'Service AC', 'harga' => 350000],
            ['id_service' => 'SRV007', 'jenis_service' => 'Ganti Aki', 'harga' => 500000],
        ];

        foreach ($services as $s) {
            Service::create($s);
        }
    }
}
