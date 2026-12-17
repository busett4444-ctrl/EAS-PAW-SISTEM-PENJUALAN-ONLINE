<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $products = [
            [
                'category_id' => $categories['elektronik-gadget'],
                'sku' => 'ELK-001',
                'name' => 'Keyboard Mekanikal Wireless 75%',
                'description' => 'Keyboard mekanikal compact dengan switch tactile, koneksi tri-mode, dan backlight putih.',
                'price' => 850000,
                'stock' => 24,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['elektronik-gadget'],
                'sku' => 'ELK-002',
                'name' => 'Mouse Ergonomis Silent Click',
                'description' => 'Mouse nirkabel ergonomis dengan sensor 4000 DPI dan baterai tahan hingga 3 bulan.',
                'price' => 320000,
                'stock' => 40,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['elektronik-gadget'],
                'sku' => 'ELK-003',
                'name' => 'Headset Studio ANC Bluetooth',
                'description' => 'Headphone over-ear dengan Active Noise Cancellation dan mikrofon jernih untuk meeting.',
                'price' => 1250000,
                'stock' => 15,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['pakaian-fashion'],
                'sku' => 'FSH-001',
                'name' => 'Jaket Windbreaker Dark Slate',
                'description' => 'Jaket ringan tahan angin dan percikan air, cocok untuk komuter harian.',
                'price' => 420000,
                'stock' => 30,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['pakaian-fashion'],
                'sku' => 'FSH-002',
                'name' => 'Kaos Katun Combed 24s Charcoal',
                'description' => 'Kaos polos premium berbahan katun combed 24s yang adem dan nyaman.',
                'price' => 135000,
                'stock' => 65,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['perabotan-rumah'],
                'sku' => 'RMH-001',
                'name' => 'Lampu Meja LED Minimalis',
                'description' => 'Lampu belajar/kerja dengan 3 mode temperatur warna dan pengatur kecerahan sentuh.',
                'price' => 275000,
                'stock' => 18,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['perabotan-rumah'],
                'sku' => 'RMH-002',
                'name' => 'Standing Desk Mat Anti-Lelah',
                'description' => 'Alas berdiri ergonomis berbahan busa padat untuk kenyamanan kerja lebih lama.',
                'price' => 390000,
                'stock' => 12,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['olahraga-outdoor'],
                'sku' => 'OLH-001',
                'name' => 'Botol Minum Insulated 1 Liter',
                'description' => 'Tumbler stainless steel double-wall menjaga suhu dingin hingga 24 jam.',
                'price' => 210000,
                'stock' => 50,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['olahraga-outdoor'],
                'sku' => 'OLH-002',
                'name' => 'Matras Yoga TPE 8mm',
                'description' => 'Matras anti-slip berbahan TPE ramah lingkungan lengkap dengan tali pembawa.',
                'price' => 245000,
                'stock' => 22,
                'is_active' => true,
            ],
            [
                'category_id' => $categories['buku-alat-tulis'],
                'sku' => 'BKU-001',
                'name' => 'Notebook Hardcover Dotted A5',
                'description' => 'Buku catatan kertas tebal 120gsm dengan pola titik untuk sketsa dan catatan.',
                'price' => 95000,
                'stock' => 80,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }
    }
}
