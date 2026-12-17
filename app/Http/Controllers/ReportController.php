<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(): View
    {
        // 1. INNER JOIN: Hanya menampilkan produk yang sudah pernah terjual beserta kategori dan total penjualannya
        $innerJoinSales = DB::table('order_details')
            ->join('orders', 'order_details.order_id', '=', 'orders.id')
            ->join('products', 'order_details.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select(
                'orders.order_code',
                'orders.order_date',
                'orders.status',
                'products.sku',
                'products.name as product_name',
                'categories.name as category_name',
                'order_details.quantity',
                'order_details.unit_price',
                'order_details.subtotal'
            )
            ->orderByDesc('orders.order_date')
            ->orderByDesc('order_details.id')
            ->get();

        // 2. LEFT JOIN: Menampilkan SEMUA produk meskipun belum pernah terjual (total_terjual = 0)
        $leftJoinProducts = DB::table('products')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->leftJoin('order_details', 'products.id', '=', 'order_details.product_id')
            ->select(
                'products.sku',
                'products.name as product_name',
                'categories.name as category_name',
                'products.stock',
                'products.price',
                DB::raw('COALESCE(SUM(order_details.quantity), 0) as total_terjual'),
                DB::raw('COALESCE(SUM(order_details.subtotal), 0) as total_omzet')
            )
            ->groupBy('products.id', 'products.sku', 'products.name', 'categories.name', 'products.stock', 'products.price')
            ->orderByDesc('total_terjual')
            ->orderBy('products.name')
            ->get();

        // 3. RIGHT JOIN: Menampilkan SEMUA pelanggan (sisi kanan) beserta ringkasan pesanan mereka (termasuk yang 0 pesanan)
        $rightJoinCustomers = DB::table('orders')
            ->rightJoin('customers', 'orders.customer_id', '=', 'customers.id')
            ->select(
                'customers.id',
                'customers.name as customer_name',
                'customers.email',
                'customers.city',
                DB::raw('COUNT(orders.id) as jumlah_pesanan'),
                DB::raw('COALESCE(SUM(orders.total_amount), 0) as total_belanja')
            )
            ->groupBy('customers.id', 'customers.name', 'customers.email', 'customers.city')
            ->orderByDesc('total_belanja')
            ->orderBy('customers.name')
            ->get();

        return view('reports.index', compact(
            'innerJoinSales',
            'leftJoinProducts',
            'rightJoinCustomers'
        ));
    }
}
