@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page_title', 'Edit Pelanggan')

@section('content')
    <div class="card" style="max-width: 780px;">
        <div class="card-header">
            <div class="card-title">Edit Pelanggan: {{ $customer->name }}</div>
            <a href="{{ route('customers.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('customers.update', $customer) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="name">Nama Lengkap *</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $customer->name) }}" class="form-control" required>
                        @error('name') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email *</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}" class="form-control" required>
                        @error('email') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="phone">Nomor Telepon *</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control" required>
                        @error('phone') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="city">Kota *</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $customer->city) }}" class="form-control" required>
                        @error('city') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label" for="address">Alamat Lengkap *</label>
                        <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address', $customer->address) }}</textarea>
                        @error('address') <div class="form-error">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Perbarui Pelanggan</button>
                    <a href="{{ route('customers.index') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
