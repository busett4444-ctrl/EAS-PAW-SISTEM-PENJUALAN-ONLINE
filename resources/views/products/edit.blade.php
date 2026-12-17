@extends('layouts.app')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
    <div class="card" style="max-width: 880px;">
        <div class="card-header">
            <div class="card-title">Edit Produk: {{ $product->name }}</div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="category_id">Kategori *</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sku">SKU Produk *</label>
                        <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control" required>
                        @error('sku') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="name">Nama Produk *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="price">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" class="form-control" required>
                        @error('price') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stock">Stok *</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" class="form-control" required>
                        @error('stock') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="description">Deskripsi Produk</label>
                        <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                        @error('description') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="image">Ganti Gambar Produk (Opsional)</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" onchange="previewProductImage(event)">
                        @error('image') <div class="form-error">{{ $message }}</div> @enderror

                        @if ($product->image_url)
                            <div class="preview-box">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                <div style="flex: 1;">
                                    <div style="font-size: 0.86rem; font-weight: 500;">Gambar Saat Ini</div>
                                    <div class="form-hint">Mengunggah gambar baru akan menggantikan gambar ini secara otomatis.</div>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" onclick="if(confirm('Hapus gambar produk ini?')) document.getElementById('deleteImageForm').submit();">
                                    Hapus Gambar
                                </button>
                            </div>
                        @endif

                        <div class="preview-box" id="previewBox" style="display: none;">
                            <img id="previewImg" src="" alt="Preview Baru">
                            <div style="font-size: 0.84rem; color: var(--text-secondary);">Pratinjau gambar pengganti</div>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label class="checkbox-row">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                            <span>Produk aktif</span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 8px;">
                    <button type="submit" class="btn btn-primary">Perbarui Produk</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>

            @if ($product->image_url)
                <form id="deleteImageForm" action="{{ route('products.image.destroy', $product) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script>
function previewProductImage(event) {
    const file = event.target.files[0];
    const box = document.getElementById('previewBox');
    const img = document.getElementById('previewImg');
    if (file) {
        img.src = URL.createObjectURL(file);
        box.style.display = 'flex';
    } else {
        box.style.display = 'none';
    }
}
</script>
@endpush
