<label for="code">Kode Catatan</label>
<input id="code" type="text" name="code" value="{{ old('code', $log->code) }}" required>
@error('code') <div class="error">{{ $message }}</div> @enderror

<label for="type">Jenis Pencatatan</label>
<select id="type" name="type" required>
    <option value="production_usage" {{ old('type', $log->type) === 'production_usage' ? 'selected' : '' }}>Pemakaian Produksi (Kurangi Stok)</option>
    <option value="leftover" {{ old('type', $log->type) === 'leftover' ? 'selected' : '' }}>Sisa Bahan (Tambah Stok)</option>
    <option value="waste" {{ old('type', $log->type) === 'waste' ? 'selected' : '' }}>Waste / Bahan Rusak (Kurangi Stok)</option>
    <option value="internal_consumption" {{ old('type', $log->type) === 'internal_consumption' ? 'selected' : '' }}>Konsumsi Internal (Kurangi Stok)</option>
</select>
@error('type') <div class="error">{{ $message }}</div> @enderror

<label for="raw_material_id">Bahan Baku</label>
<select id="raw_material_id" name="raw_material_id" required>
    <option value="">-- Pilih Bahan Baku --</option>
    @foreach ($materials as $item)
        <option value="{{ $item->id }}" {{ (string) old('raw_material_id', $log->raw_material_id) === (string) $item->id ? 'selected' : '' }}>
            {{ $item->name }} ({{ $item->code }}) — Stok: {{ $item->current_stock }} {{ $item->unit }}
        </option>
    @endforeach
</select>
@error('raw_material_id') <div class="error">{{ $message }}</div> @enderror

<label for="product_id">Menu Terkait (Opsional, untuk Pemakaian Produksi)</label>
<select id="product_id" name="product_id">
    <option value="">-- Tidak terkait menu tertentu --</option>
    @foreach ($products as $product)
        <option value="{{ $product->id }}" {{ (string) old('product_id', $log->product_id) === (string) $product->id ? 'selected' : '' }}>
            {{ $product->name }} ({{ $product->sku }})
        </option>
    @endforeach
</select>
@error('product_id') <div class="error">{{ $message }}</div> @enderror

<label for="log_date">Tanggal</label>
<input id="log_date" type="date" name="log_date" value="{{ old('log_date', optional($log->log_date)->format('Y-m-d')) }}" required>
@error('log_date') <div class="error">{{ $message }}</div> @enderror

<label for="quantity">Jumlah</label>
<input id="quantity" type="number" step="0.01" min="0.01" name="quantity" value="{{ old('quantity', $log->quantity) }}" required>
@error('quantity') <div class="error">{{ $message }}</div> @enderror

<label for="note">Keterangan / Alasan</label>
<textarea id="note" name="note" rows="2" placeholder="Contoh: Produksi shift pagi / Santan basi / Makan siang tim">{{ old('note', $log->note) }}</textarea>
@error('note') <div class="error">{{ $message }}</div> @enderror