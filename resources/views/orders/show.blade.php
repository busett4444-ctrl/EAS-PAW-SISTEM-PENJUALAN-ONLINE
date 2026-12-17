@extends('layouts.app')

@section('title', $order->order_code)
@section('page_title', 'Invoice & Detail Pesanan')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">Pesanan <span class="code-pill">{{ $order->order_code }}</span></div>
                <div class="card-subtitle">Tanggal: {{ $order->order_date->format('d M Y') }}</div>
            </div>
            <div class="actions-cell">
                <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary btn-sm">Edit Pesanan</a>
                <a href="{{ route('orders.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div class="grid-2" style="margin-bottom: 18px;">
                <div>
                    <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--text-muted);">Informasi Pelanggan</div>
                    <div style="font-size: 1.05rem; font-weight: 600; margin-top: 4px;">{{ $order->customer->name }}</div>
                    <div style="color: var(--text-secondary); font-size: 0.88rem;">{{ $order->customer->email }} • {{ $order->customer->phone }}</div>
                    <div style="color: var(--text-secondary); font-size: 0.88rem;">{{ $order->customer->address }}, {{ $order->customer->city }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 0.78rem; text-transform: uppercase; color: var(--text-muted);">Status & Total</div>
                    <div style="margin-top: 6px;">
                        <span class="badge badge-info">{{ $order->status_label }}</span>
                    </div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: var(--accent); margin-top: 8px;">
                        {{ $order->formatted_total }}
                    </div>
                </div>
            </div>

            @if ($order->notes)
                <div style="padding: 12px 14px; background-color: var(--bg-input); border: 1px solid var(--border-subtle); border-radius: 8px; color: var(--text-secondary); font-size: 0.88rem;">
                    <strong>Catatan:</strong> {{ $order->notes }}
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Rincian Item Pesanan</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>SKU</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Harga Satuan</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->orderDetails as $detail)
                        <tr>
                            <td><span class="code-pill">{{ $detail->product->sku }}</span></td>
                            <td>
                                <a href="{{ route('products.show', $detail->product) }}" style="color: var(--text-primary); font-weight: 600;">
                                    {{ $detail->product->name }}
                                </a>
                            </td>
                            <td><span class="badge badge-neutral">{{ $detail->product->category->name }}</span></td>
                            <td>Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $detail->quantity }} pcs</td>
                            <td><strong>{{ $detail->formatted_subtotal }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
