@extends('layouts.app')

@section('title', 'Pelanggan')
@section('page_title', 'Manajemen Pelanggan')

@section('content')
    <div class="toolbar">
        <form action="{{ route('customers.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="max-width: 320px;" placeholder="Cari nama, email, kota, atau telepon...">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('customers.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('customers.create') }}" class="btn btn-primary">+ Tambah Pelanggan</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Kota</th>
                        <th>Total Pesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($customers as $customer)
                        <tr>
                            <td>
                                <a href="{{ route('customers.show', $customer) }}" style="font-weight: 600; color: var(--text-primary);">
                                    {{ $customer->name }}
                                </a>
                            </td>
                            <td style="color: var(--text-secondary);">{{ $customer->email }}</td>
                            <td>{{ $customer->phone }}</td>
                            <td><span class="badge badge-neutral">{{ $customer->city }}</span></td>
                            <td><span class="badge badge-info">{{ $customer->orders_count }} pesanan</span></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Data pelanggan tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $customers->links('partials.pagination') }}
    </div>
@endsection
