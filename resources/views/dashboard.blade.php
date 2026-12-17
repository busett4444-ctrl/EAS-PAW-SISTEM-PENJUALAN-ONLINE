@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Toko Online')

@section('content')
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total Produk</div>
            <div class="stat-value">{{ $stats['products'] }}</div>
            <div class="stat-hint">{{ $stats['low_stock'] }} produk stok menipis (&le; 15)</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Kategori Produk</div>
            <div class="stat-value">{{ $stats['categories'] }}</div>
            <div class="stat-hint">Pengelompokan katalog toko</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pelanggan</div>
            <div class="stat-value">{{ $stats['customers'] }}</div>
            <div class="stat-hint">Pelanggan terdaftar</div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pesanan</div>
            <div class="stat-value">{{ $stats['orders'] }}</div>
            <div class="stat-hint">Omzet aktif: Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="grid-2">
        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Pesanan Terbaru</div>
                    <div class="card-subtitle">5 transaksi terakhir yang masuk</div>
                </div>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>
                                    <a href="{{ route('orders.show', $order) }}" class="code-pill">{{ $order->order_code }}</a>
                                </td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->formatted_total }}</td>
                                <td>
                                    @php
                                        $badgeClass = match($order->status) {
                                            'completed' => 'badge-success',
                                            'shipped' => 'badge-info',
                                            'processing' => 'badge-warning',
                                            'cancelled' => 'badge-danger',
                                            default => 'badge-neutral',
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }}">{{ $order->status_label }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <div class="card-title">Produk Terlaris</div>
                    <div class="card-subtitle">Agregasi dari detail pesanan (Inner Join)</div>
                </div>
                <a href="{{ route('reports.index') }}" class="btn btn-secondary btn-sm">Laporan Join</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Terjual</th>
                            <th>Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($topProducts as $item)
                            <tr>
                                <td>
                                    <div>{{ $item->name }}</div>
                                    <small style="color: var(--text-muted);">{{ $item->sku }}</small>
                                </td>
                                <td><span class="badge badge-neutral">{{ $item->category_name }}</span></td>
                                <td>{{ $item->total_qty }} pcs</td>
                                <td>Rp {{ number_format($item->total_sales, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="empty-state">Belum ada data penjualan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
