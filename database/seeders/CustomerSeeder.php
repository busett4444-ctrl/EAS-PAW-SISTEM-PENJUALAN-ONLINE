<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Andi Pratama',
                'email' => 'andi.pratama@example.com',
                'phone' => '081234567801',
                'address' => 'Jl. Ahmad Yani No. 45, Wonokromo',
                'city' => 'Surabaya',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone' => '081234567802',
                'address' => 'Jl. Dago Pakar No. 12, Coblong',
                'city' => 'Bandung',
            ],
            [
                'name' => 'Citra Lestari',
                'email' => 'citra.lestari@example.com',
                'phone' => '081234567803',
                'address' => 'Jl. Sudirman Kav. 21, Setiabudi',
                'city' => 'Jakarta Selatan',
            ],
            [
                'name' => 'Dewi Anggraini',
                'email' => 'dewi.anggraini@example.com',
                'phone' => '081234567804',
                'address' => 'Jl. Malioboro No. 88, Gedongtengen',
                'city' => 'Yogyakarta',
            ],
            [
                'name' => 'Eko Wijaya',
                'email' => 'eko.wijaya@example.com',
                'phone' => '081234567805',
                'address' => 'Jl. Pemuda No. 103, Semarang Tengah',
                'city' => 'Semarang',
            ],
            [
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@example.com',
                'phone' => '081234567806',
                'address' => 'Jl. Ijen No. 19, Klojen',
                'city' => 'Malang',
            ],
            [
                'name' => 'Gita Permata',
                'email' => 'gita.permata@example.com',
                'phone' => '081234567807',
                'address' => 'Jl. Teuku Umar No. 54, Denpasar Barat',
                'city' => 'Denpasar',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(['email' => $customer['email']], $customer);
        }
    }
}
