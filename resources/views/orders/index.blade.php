@extends('layouts.app')

@section('title', 'Pesanan')
@section('page_title', 'Manajemen Pesanan')

@section('content')
    <div class="toolbar">
        <form action="{{ route('orders.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="max-width: 280px;" placeholder="Cari kode pesanan atau pelanggan...">
            <select name="status" class="form-select" style="max-width: 200px;">
                <option value="">Semua Status</option>
                @foreach (\App\Models\Order::STATUSES as $key => $label)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if ($search !== '' || $status !== '')
                <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('orders.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode Pesanan</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Jumlah Item</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td><span class="code-pill">{{ $order->order_code }}</span></td>
                            <td>{{ $order->order_date->format('d M Y') }}</td>
                            <td>{{ $order->customer->name }}</td>
                            <td>{{ $order->order_details_count }} item</td>
                            <td><strong>{{ $order->formatted_total }}</strong></td>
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
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('orders.edit', $order) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">Belum ada pesanan yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $orders->links('partials.pagination') }}
    </div>
@endsection
