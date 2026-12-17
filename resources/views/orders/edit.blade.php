@extends('layouts.app')

@section('title', 'Edit Pesanan')
@section('page_title', 'Edit Pesanan: ' . $order->order_code)

@section('content')
    <div class="card">
        <div class="card-header">
            <div class="card-title">Edit Pesanan {{ $order->order_code }}</div>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary btn-sm">Kembali</a>
        </div>
        <div class="card-body">
            <form action="{{ route('orders.update', $order) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label" for="customer_id">Pelanggan *</label>
                        <select id="customer_id" name="customer_id" class="form-select" required>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }} ({{ $customer->city }})
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="order_date">Tanggal Pesanan *</label>
                        <input type="date" id="order_date" name="order_date" value="{{ old('order_date', $order->order_date->format('Y-m-d')) }}" class="form-control" required>
                        @error('order_date') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="status">Status Pesanan *</label>
                        <select id="status" name="status" class="form-select" required>
                            @foreach (\App\Models\Order::STATUSES as $key => $label)
                                <option value="{{ $key }}" {{ old('status', $order->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="form-error">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="notes">Catatan</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes', $order->notes) }}" class="form-control">
                    </div>
                </div>

                <div style="margin-top: 10px; margin-bottom: 12px; display: flex; align-items: center; justify-content: space-between;">
                    <h3 style="font-size: 0.95rem; font-weight: 600;">Detail Item Pesanan</h3>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addOrderItem()">+ Tambah Baris Produk</button>
                </div>

                <div id="orderItemsContainer" style="display: flex; flex-direction: column; gap: 10px; margin-bottom: 20px;">
                    @foreach ($order->orderDetails as $idx => $detail)
                        <div class="order-item-row" style="display: grid; grid-template-columns: 2fr 1fr auto; gap: 10px; align-items: center;">
                            <select name="items[{{ $idx }}][product_id]" class="form-select" required>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ $detail->product_id == $product->id ? 'selected' : '' }}>
                                        {{ $product->sku }} — {{ $product->name }} ({{ $product->formatted_price }})
                                    </option>
                                @endforeach
                            </select>
                            <input type="number" name="items[{{ $idx }}][quantity]" value="{{ $detail->quantity }}" min="1" class="form-control" required>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeOrderItem(this)">Hapus</button>
                        </div>
                    @endforeach
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Perbarui Pesanan</button>
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
let itemIndex = {{ $order->orderDetails->count() }};
const productOptions = `
    <option value="">-- Pilih Produk --</option>
    @foreach ($products as $product)
        <option value="{{ $product->id }}">{{ $product->sku }} — {{ addslashes($product->name) }} ({{ $product->formatted_price }})</option>
    @endforeach
`;

function addOrderItem() {
    const container = document.getElementById('orderItemsContainer');
    const row = document.createElement('div');
    row.className = 'order-item-row';
    row.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr auto; gap: 10px; align-items: center;';
    row.innerHTML = `
        <select name="items[${itemIndex}][product_id]" class="form-select" required>${productOptions}</select>
        <input type="number" name="items[${itemIndex}][quantity]" value="1" min="1" class="form-control" required>
        <button type="button" class="btn btn-danger btn-sm" onclick="removeOrderItem(this)">Hapus</button>
    `;
    container.appendChild(row);
    itemIndex++;
}

function removeOrderItem(btn) {
    const rows = document.querySelectorAll('.order-item-row');
    if (rows.length > 1) {
        btn.closest('.order-item-row').remove();
    }
}
</script>
@endpush
