@extends('layouts.app')

@section('title', $product->name)
@section('page_title', 'Detail Produk')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $product->name }}</div>
                <div class="card-subtitle">SKU: <span class="code-pill">{{ $product->sku }}</span></div>
            </div>
            <div class="actions-cell">
                <a href="{{ route('products.edit', $product) }}" class="btn btn-primary btn-sm">Edit Produk</a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div style="display: flex; flex-wrap: wrap; gap: 24px; align-items: flex-start;">
                <div style="width: 240px;">
                    @if ($product->image_url)
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 12px; border: 1px solid var(--border-strong); object-fit: cover;">
                        <form action="{{ route('products.image.destroy', $product) }}" method="POST" style="margin-top: 10px;" onsubmit="return confirm('Hapus gambar produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" style="width: 100%;">Hapus Gambar</button>
                        </form>
                    @else
                        <div class="thumb-placeholder" style="width: 100%; height: 220px; font-size: 0.9rem;">Belum ada gambar</div>
                    @endif
                </div>

                <div style="flex: 1; min-width: 260px;">
                    <div style="display: flex; gap: 10px; margin-bottom: 14px;">
                        <span class="badge badge-neutral">{{ $product->category->name }}</span>
                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>

                    <div style="font-size: 1.65rem; font-weight: 700; color: var(--accent); margin-bottom: 8px;">
                        {{ $product->formatted_price }}
                    </div>
                    <div style="font-size: 0.9rem; color: var(--text-secondary); margin-bottom: 16px;">
                        Stok tersedia: <strong>{{ $product->stock }} pcs</strong>
                    </div>

                    <div style="padding: 14px; background-color: var(--bg-input); border: 1px solid var(--border-subtle); border-radius: 10px; color: var(--text-secondary);">
                        {{ $product->description ?: 'Tidak ada deskripsi tambahan.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Riwayat Pesanan Produk Ini</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($product->orderDetails as $detail)
                        <tr>
                            <td><a href="{{ route('orders.show', $detail->order) }}" class="code-pill">{{ $detail->order->order_code }}</a></td>
                            <td>{{ $detail->order->order_date->format('d M Y') }}</td>
                            <td>{{ $detail->order->customer->name }}</td>
                            <td>{{ $detail->quantity }} pcs</td>
                            <td>{{ $detail->formatted_subtotal }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Produk ini belum pernah dipesan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
