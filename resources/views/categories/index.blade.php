@extends('layouts.app')

@section('title', 'Kategori')
@section('page_title', 'Manajemen Kategori')

@section('content')
    <div class="toolbar">
        <form action="{{ route('categories.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="max-width: 300px;" placeholder="Cari nama atau deskripsi kategori...">
            <button type="submit" class="btn btn-secondary">Cari</button>
            @if ($search !== '')
                <a href="{{ route('categories.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('categories.create') }}" class="btn btn-primary">+ Tambah Kategori</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Kategori</th>
                        <th>Slug</th>
                        <th>Deskripsi</th>
                        <th>Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $index }}</td>
                            <td><strong>{{ $category->name }}</strong></td>
                            <td><span class="code-pill">{{ $category->slug }}</span></td>
                            <td style="color: var(--text-secondary);">{{ $category->description ?? '-' }}</td>
                            <td><span class="badge badge-info">{{ $category->products_count }} produk</span></td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">Data kategori tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $categories->links('partials.pagination') }}
    </div>
@endsection
