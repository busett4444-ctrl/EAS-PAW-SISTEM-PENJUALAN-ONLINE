<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::pluck('id', 'email');
        $products = Product::all()->keyBy('sku');

        $ordersData = [
            [
                'order_code' => 'ORD-202612-001',
                'customer_email' => 'andi.pratama@example.com',
                'order_date' => '2026-12-05',
                'status' => 'completed',
                'notes' => 'Kirim dengan bubble wrap tambahan.',
                'items' => [
                    ['sku' => 'ELK-001', 'quantity' => 1],
                    ['sku' => 'ELK-002', 'quantity' => 2],
                ],
            ],
            [
                'order_code' => 'ORD-202612-002',
                'customer_email' => 'budi.santoso@example.com',
                'order_date' => '2026-12-08',
                'status' => 'completed',
                'notes' => 'Pengiriman reguler ke kantor.',
                'items' => [
                    ['sku' => 'ELK-003', 'quantity' => 1],
                    ['sku' => 'FSH-002', 'quantity' => 3],
                ],
            ],
            [
                'order_code' => 'ORD-202612-003',
                'customer_email' => 'citra.lestari@example.com',
                'order_date' => '2026-12-10',
                'status' => 'shipped',
                'notes' => 'Hubungi penerima sebelum kurir tiba.',
                'items' => [
                    ['sku' => 'FSH-001', 'quantity' => 1],
                    ['sku' => 'RMH-001', 'quantity' => 2],
                ],
            ],
            [
                'order_code' => 'ORD-202612-004',
                'customer_email' => 'dewi.anggraini@example.com',
                'order_date' => '2026-12-12',
                'status' => 'processing',
                'notes' => null,
                'items' => [
                    ['sku' => 'OLH-001', 'quantity' => 2],
                    ['sku' => 'BKU-001', 'quantity' => 4],
                ],
            ],
            [
                'order_code' => 'ORD-202612-005',
                'customer_email' => 'eko.wijaya@example.com',
                'order_date' => '2026-12-15',
                'status' => 'pending',
                'notes' => 'Menunggu konfirmasi pembayaran.',
                'items' => [
                    ['sku' => 'ELK-001', 'quantity' => 1],
                    ['sku' => 'FSH-001', 'quantity' => 1],
                ],
            ],
            [
                'order_code' => 'ORD-202612-006',
                'customer_email' => 'andi.pratama@example.com',
                'order_date' => '2026-12-16',
                'status' => 'completed',
                'notes' => 'Repeat order peralatan kerja.',
                'items' => [
                    ['sku' => 'RMH-001', 'quantity' => 1],
                    ['sku' => 'BKU-001', 'quantity' => 2],
                ],
            ],
        ];

        foreach ($ordersData as $data) {
            $order = Order::updateOrCreate(
                ['order_code' => $data['order_code']],
                [
                    'customer_id' => $customers[$data['customer_email']],
                    'order_date' => $data['order_date'],
                    'status' => $data['status'],
                    'total_amount' => 0,
                    'notes' => $data['notes'],
                ]
            );

            $order->orderDetails()->delete();
            $total = 0;

            foreach ($data['items'] as $item) {
                $product = $products[$item['sku']];
                $subtotal = $product->price * $item['quantity'];
                $total += $subtotal;

                OrderDetail::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);
        }
    }
}
