@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="card" style="max-width: 880px;">
        <div class="card-header">
            <div class="card-title">Form Tambah Produk</div>
            <a href="{{ route('products.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="category_id">Kategori *</label>
                        <select id="category_id" name="category_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="sku">SKU Produk *</label>
                        <input type="text" id="sku" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="Contoh: ELK-010" required>
                        @error('sku') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="name">Nama Produk *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Masukkan nama produk" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="price">Harga (Rp) *</label>
                        <input type="number" id="price" name="price" value="{{ old('price', 0) }}" min="0" class="form-control" required>
                        @error('price') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stock">Stok *</label>
                        <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" class="form-control" required>
                        @error('stock') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="description">Deskripsi Produk</label>
                        <textarea id="description" name="description" rows="4" class="form-control" placeholder="Spesifikasi atau keterangan produk...">{{ old('description') }}</textarea>
                        @error('description') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="image">Gambar Produk (JPG, PNG, WEBP maks. 2MB)</label>
                        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" class="form-control" onchange="previewProductImage(event)">
                        @error('image') <div class="form-error">{{ $message }}</div> @enderror
                        <div class="preview-box" id="previewBox" style="display: none;">
                            <img id="previewImg" src="" alt="Preview">
                            <div style="font-size: 0.84rem; color: var(--text-secondary);">Pratinjau gambar yang akan diunggah</div>
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label class="checkbox-row">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                            <span>Produk aktif dan tersedia untuk dipesan</span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; gap: 10px; margin-top: 8px;">
                    <button type="submit" class="btn btn-primary">Simpan Produk</button>
                    <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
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
