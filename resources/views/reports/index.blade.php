@extends('layouts.app')

@section('title', 'Laporan Join SQL')
@section('page_title', 'Laporan & Pengolahan Data (INNER, LEFT, RIGHT JOIN)')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">1. INNER JOIN — Riwayat Item Terjual</div>
                <div class="card-subtitle">
                    Menggabungkan <span class="code-pill">order_details</span>, <span class="code-pill">orders</span>, <span class="code-pill">products</span>, dan <span class="code-pill">categories</span>. Hanya menampilkan produk yang memiliki transaksi.
                </div>
            </div>
            <span class="badge badge-info">{{ $innerJoinSales->count() }} baris</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>SKU</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($innerJoinSales as $row)
                        <tr>
                            <td><span class="code-pill">{{ $row->order_code }}</span></td>
                            <td>{{ \Carbon\Carbon::parse($row->order_date)->format('d M Y') }}</td>
                            <td><span class="code-pill">{{ $row->sku }}</span></td>
                            <td>{{ $row->product_name }}</td>
                            <td><span class="badge badge-neutral">{{ $row->category_name }}</span></td>
                            <td>{{ $row->quantity }}</td>
                            <td>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Tidak ada data transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">2. LEFT JOIN — Performa Seluruh Produk</div>
                <div class="card-subtitle">
                    <span class="code-pill">products LEFT JOIN order_details</span>. Menampilkan seluruh produk termasuk yang belum pernah terjual (<span class="code-pill">0 pcs</span>).
                </div>
            </div>
            <span class="badge badge-warning">{{ $leftJoinProducts->count() }} produk</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Stok</th>
                        <th>Total Terjual</th>
                        <th>Total Omzet</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($leftJoinProducts as $row)
                        <tr>
                            <td><span class="code-pill">{{ $row->sku }}</span></td>
                            <td>{{ $row->product_name }}</td>
                            <td><span class="badge badge-neutral">{{ $row->category_name }}</span></td>
                            <td>{{ $row->stock }} pcs</td>
                            <td>
                                <span class="badge {{ $row->total_terjual > 0 ? 'badge-success' : 'badge-danger' }}">
                                    {{ $row->total_terjual }} pcs
                                </span>
                            </td>
                            <td>Rp {{ number_format($row->total_omzet, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-state">Tidak ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">3. RIGHT JOIN — Aktivitas Belanja Seluruh Pelanggan</div>
                <div class="card-subtitle">
                    <span class="code-pill">orders RIGHT JOIN customers</span>. Menampilkan seluruh pelanggan termasuk yang belum pernah melakukan pesanan (<span class="code-pill">0 pesanan</span>).
                </div>
            </div>
            <span class="badge badge-success">{{ $rightJoinCustomers->count() }} pelanggan</span>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Email</th>
                        <th>Kota</th>
                        <th>Jumlah Pesanan</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rightJoinCustomers as $row)
                        <tr>
                            <td><strong>{{ $row->customer_name }}</strong></td>
                            <td style="color: var(--text-secondary);">{{ $row->email }}</td>
                            <td><span class="badge badge-neutral">{{ $row->city }}</span></td>
                            <td>
                                <span class="badge {{ $row->jumlah_pesanan > 0 ? 'badge-info' : 'badge-danger' }}">
                                    {{ $row->jumlah_pesanan }} pesanan
                                </span>
                            </td>
                            <td>Rp {{ number_format($row->total_belanja, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state">Tidak ada pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
