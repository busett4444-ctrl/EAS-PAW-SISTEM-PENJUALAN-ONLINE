@extends('layouts.app')

@section('title', 'Produk')
@section('page_title', 'Manajemen Produk')

@section('content')
    <div class="toolbar">
        <form action="{{ route('products.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" class="form-control" style="max-width: 280px;" placeholder="Cari SKU atau nama produk...">
            <select name="category_id" class="form-select" style="max-width: 220px;">
                <option value="0">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $categoryId == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-secondary">Filter</button>
            @if ($search !== '' || $categoryId > 0)
                <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="thumb">
                                @else
                                    <div class="thumb-placeholder">No Img</div>
                                @endif
                            </td>
                            <td><span class="code-pill">{{ $product->sku }}</span></td>
                            <td>
                                <a href="{{ route('products.show', $product) }}" style="font-weight: 600; color: var(--text-primary);">
                                    {{ $product->name }}
                                </a>
                            </td>
                            <td><span class="badge badge-neutral">{{ $product->category->name }}</span></td>
                            <td>{{ $product->formatted_price }}</td>
                            <td>
                                <span class="badge {{ $product->stock <= 15 ? 'badge-warning' : 'badge-info' }}">
                                    {{ $product->stock }} pcs
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="actions-cell">
                                    <a href="{{ route('products.show', $product) }}" class="btn btn-secondary btn-sm">Detail</a>
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-secondary btn-sm">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini beserta gambarnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-state">Produk tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links('partials.pagination') }}
    </div>
@endsection
