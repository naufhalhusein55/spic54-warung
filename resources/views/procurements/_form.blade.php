<label for="code">Kode Pengadaan</label>
<input id="code" type="text" name="code" value="{{ old('code', $procurement->code ?? 'PO-' . now()->format('YmdHis')) }}" required>
@error('code') <div class="error">{{ $message }}</div> @enderror

<label for="raw_material_id">Bahan Baku</label>
<select id="raw_material_id" name="raw_material_id" required>
    <option value="">-- Pilih Bahan Baku --</option>
    @foreach ($materials as $item)
        <option value="{{ $item->id }}" {{ (string) old('raw_material_id', $procurement->raw_material_id) === (string) $item->id ? 'selected' : '' }}>
            {{ $item->name }} ({{ $item->code }}) — Stok: {{ $item->current_stock }} {{ $item->unit }}
        </option>
    @endforeach
</select>
@error('raw_material_id') <div class="error">{{ $message }}</div> @enderror

<label for="procurement_date">Tanggal</label>
<input id="procurement_date" type="date" name="procurement_date" value="{{ old('procurement_date', optional($procurement->procurement_date)->format('Y-m-d')) }}" required>
@error('procurement_date') <div class="error">{{ $message }}</div> @enderror

<label for="supplier">Pemasok / Tempat Belanja</label>
<input id="supplier" type="text" name="supplier" value="{{ old('supplier', $procurement->supplier) }}" placeholder="Contoh: Pemasok Ajibarang / Pasar">
@error('supplier') <div class="error">{{ $message }}</div> @enderror

<label for="qty_requested">Jumlah Dibutuhkan / Dipesan</label>
<input id="qty_requested" type="number" step="0.01" min="0.01" name="qty_requested" value="{{ old('qty_requested', $procurement->qty_requested) }}" required>
@error('qty_requested') <div class="error">{{ $message }}</div> @enderror

<label for="qty_accepted">Jumlah Layak Diterima (Masuk Stok)</label>
<input id="qty_accepted" type="number" step="0.01" min="0" name="qty_accepted" value="{{ old('qty_accepted', $procurement->qty_accepted ?? 0) }}">
@error('qty_accepted') <div class="error">{{ $message }}</div> @enderror

<label for="qty_rejected">Jumlah Rusak / Tidak Layak (QC)</label>
<input id="qty_rejected" type="number" step="0.01" min="0" name="qty_rejected" value="{{ old('qty_rejected', $procurement->qty_rejected ?? 0) }}">
@error('qty_rejected') <div class="error">{{ $message }}</div> @enderror

<label for="total_cost">Total Biaya (Rp)</label>
<input id="total_cost" type="number" step="0.01" min="0" name="total_cost" value="{{ old('total_cost', $procurement->total_cost ?? 0) }}">
@error('total_cost') <div class="error">{{ $message }}</div> @enderror

<label for="status">Status</label>
<select id="status" name="status" required>
    @foreach (['requested' => 'Diajukan', 'purchased' => 'Sudah Dibeli', 'received' => 'Diterima (Tambah Stok)'] as $val => $label)
        <option value="{{ $val }}" {{ old('status', $procurement->status) === $val ? 'selected' : '' }}>{{ $label }}</option>
    @endforeach
</select>
@error('status') <div class="error">{{ $message }}</div> @enderror

<label for="receipt_photo">Foto Nota / Struk</label>
<input id="receipt_photo" type="file" name="receipt_photo" accept="image/*">
@error('receipt_photo') <div class="error">{{ $message }}</div> @enderror

@if ($procurement->receipt_photo)
    <div style="margin-top: 8px;">
        <img src="{{ asset('storage/' . $procurement->receipt_photo) }}" alt="Nota" style="width: 120px; height: 120px; object-fit: cover; border-radius: 8px;">
    </div>
@endif

<label for="no_receipt_note">Catatan Jika Tanpa Nota</label>
<input id="no_receipt_note" type="text" name="no_receipt_note" value="{{ old('no_receipt_note', $procurement->no_receipt_note) }}" placeholder="Isi jika pembelian tidak mengeluarkan nota">
@error('no_receipt_note') <div class="error">{{ $message }}</div> @enderror

<label for="quality_note">Catatan Pemeriksaan Kualitas (QC)</label>
<textarea id="quality_note" name="quality_note" rows="2" placeholder="Contoh: Kelapa tua bagus, 2 butir pecah">{{ old('quality_note', $procurement->quality_note) }}</textarea>
@error('quality_note') <div class="error">{{ $message }}</div> @enderror