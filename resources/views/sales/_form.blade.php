<label for="code">Kode Transaksi</label>
<input id="code" type="text" name="code" value="{{ old('code', $sale->code) }}" required>
@error('code') <div class="error">{{ $message }}</div> @enderror

<label for="product_id">Menu Produk</label>
<select id="product_id" name="product_id" required>
    <option value="">-- Pilih Menu --</option>
    @foreach ($products as $product)
        <option value="{{ $product->id }}" {{ (string) old('product_id', $sale->product_id) === (string) $product->id ? 'selected' : '' }}>
            {{ $product->name }} ({{ $product->sku }}) — Harga: Rp {{ number_format($product->price, 0, ',', '.') }} · Stok: {{ $product->ready_stock }}
        </option>
    @endforeach
</select>
@error('product_id') <div class="error">{{ $message }}</div> @enderror

<label for="sale_date">Tanggal Penjualan</label>
<input id="sale_date" type="date" name="sale_date" value="{{ old('sale_date', optional($sale->sale_date)->format('Y-m-d')) }}" required>
@error('sale_date') <div class="error">{{ $message }}</div> @enderror

<label for="quantity_sold">Jumlah Terjual (Porsi)</label>
<input id="quantity_sold" type="number" min="1" name="quantity_sold" value="{{ old('quantity_sold', $sale->quantity_sold) }}" required>
@error('quantity_sold') <div class="error">{{ $message }}</div> @enderror

<label for="closing_stock">Stok Akhir Fisik Menu (Opsional, untuk Rekonsiliasi)</label>
<input id="closing_stock" type="number" min="0" name="closing_stock" value="{{ old('closing_stock', $sale->closing_stock) }}" placeholder="Kosongkan agar otomatis mengikuti sisa stok sistem">
@error('closing_stock') <div class="error">{{ $message }}</div> @enderror

<label for="payment_method">Metode Pembayaran</label>
<input id="payment_method" type="text" name="payment_method" value="{{ old('payment_method', $sale->payment_method ?? 'Tunai') }}" placeholder="Contoh: Tunai / QRIS / Transfer" required>
@error('payment_method') <div class="error">{{ $message }}</div> @enderror

<label for="note">Catatan</label>
<textarea id="note" name="note" rows="2" placeholder="Contoh: Rekap penjualan shift malam">{{ old('note', $sale->note) }}</textarea>
@error('note') <div class="error">{{ $message }}</div> @enderror