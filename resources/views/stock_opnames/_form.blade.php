<label for="code">Kode Stock Opname</label>
<input id="code" type="text" name="code" value="{{ old('code', $opname->code) }}" required>
@error('code') <div class="error">{{ $message }}</div> @enderror

<label for="raw_material_id">Bahan Baku</label>
<select id="raw_material_id" name="raw_material_id" required>
    <option value="">-- Pilih Bahan Baku --</option>
    @foreach ($materials as $item)
        <option value="{{ $item->id }}" {{ (string) old('raw_material_id', $opname->raw_material_id) === (string) $item->id ? 'selected' : '' }}>
            {{ $item->name }} ({{ $item->code }}) — Stok Sistem: {{ $item->current_stock }} {{ $item->unit }}
        </option>
    @endforeach
</select>
@error('raw_material_id') <div class="error">{{ $message }}</div> @enderror

<label for="opname_date">Tanggal Opname</label>
<input id="opname_date" type="date" name="opname_date" value="{{ old('opname_date', optional($opname->opname_date)->format('Y-m-d')) }}" required>
@error('opname_date') <div class="error">{{ $message }}</div> @enderror

<label for="physical_stock">Stok Fisik Hasil Hitung Aktual</label>
<input id="physical_stock" type="number" step="0.01" min="0" name="physical_stock" value="{{ old('physical_stock', $opname->physical_stock) }}" required>
@error('physical_stock') <div class="error">{{ $message }}</div> @enderror

<label style="display: inline-flex; align-items: center; gap: 8px; margin-top: 14px;">
    <input type="checkbox" name="adjust_stock" value="1" {{ old('adjust_stock', $opname->adjust_stock ?? true) ? 'checked' : '' }} style="width: auto;">
    Sesuaikan stok sistem agar sama dengan stok fisik
</label>

<label for="note">Catatan Selisih / Pemeriksaan</label>
<textarea id="note" name="note" rows="2" placeholder="Contoh: Selisih penyusutan / perhitungan akhir pekan">{{ old('note', $opname->note) }}</textarea>
@error('note') <div class="error">{{ $message }}</div> @enderror