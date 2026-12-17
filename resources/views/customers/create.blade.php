@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page_title', 'Tambah Pelanggan Baru')

@section('content')
    <div class="card" style="max-width: 780px;">
        <div class="card-header">
            <div class="card-title">Form Tambah Pelanggan</div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" required>
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor Telepon *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" class="form-control" placeholder="0812..." required>
                        @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="city">Kota *</label>
                        <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control" required>
                        @error('city') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="address">Alamat Lengkap *</label>
                        <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address') }}</textarea>
                        @error('address') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Simpan Pelanggan</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
