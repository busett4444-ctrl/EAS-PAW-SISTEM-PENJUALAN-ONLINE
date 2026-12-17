@extends('layouts.app')

@section('title', $customer->name)
@section('page_title', 'Detail Pelanggan')

@section('content')
    <div class="card">
        <div class="card-header">
            <div>
                <div class="card-title">{{ $customer->name }}</div>
                <div class="card-subtitle">{{ $customer->email }} • {{ $customer->phone }}</div>
            </div>
            <div class="actions-cell">
                <a href="{{ route('customers.edit', $customer) }}" class="btn btn-primary btn-sm">Edit</a>
                <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div style="color: var(--text-secondary);">
                <strong>Alamat:</strong> {{ $customer->address }}, {{ $customer->city }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Riwayat Pesanan Pelanggan</div>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Total Belanja</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customer->orders as $order)
                        <tr>
                            <td><span class="code-pill">{{ $order->order_code }}</span></td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td><span class="badge badge-neutral">{{ $order->status_label }}</span></td>
                            <td>{{ $order->formatted_total }}</td>
                            <td><a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Lihat Invoice</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">Pelanggan ini belum memiliki pesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
