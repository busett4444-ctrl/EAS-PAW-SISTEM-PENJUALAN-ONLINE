<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik & Gadget', 'slug' => 'elektronik-gadget', 'description' => 'Perangkat elektronik, audio, dan aksesori kerja modern.'],
            ['name' => 'Pakaian & Fashion', 'slug' => 'pakaian-fashion', 'description' => 'Koleksi pakaian kasual dan formal berkualitas tinggi.'],
            ['name' => 'Perabotan & Rumah', 'slug' => 'perabotan-rumah', 'description' => 'Perlengkapan rumah tangga dan dekorasi minimalis.'],
            ['name' => 'Olahraga & Outdoor', 'slug' => 'olahraga-outdoor', 'description' => 'Peralatan kebugaran, lari, dan aktivitas luar ruang.'],
            ['name' => 'Buku & Alat Tulis', 'slug' => 'buku-alat-tulis', 'description' => 'Buku referensi teknologi, catatan, dan alat tulis kantor.'],
            ['name' => 'Kesehatan & Perawatan', 'slug' => 'kesehatan-perawatan', 'description' => 'Produk perawatan diri dan suplemen harian.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }
    }
}
