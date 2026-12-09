<label for="code">Kode Bahan</label>
<input id="code" type="text" name="code" value="{{ old('code', $material->code) }}" placeholder="Contoh: BHN-001" required>
@error('code') <div class="error">{{ $message }}</div> @enderror

<label for="name">Nama Bahan Baku</label>
<input id="name" type="text" name="name" value="{{ old('name', $material->name) }}" placeholder="Contoh: Pisang Ambon" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

<label for="category">Kategori</label>
<input id="category" type="text" name="category" value="{{ old('category', $material->category) }}" placeholder="Contoh: Bahan Utama / Kemasan / Bumbu" required>
@error('category') <div class="error">{{ $message }}</div> @enderror

<label for="unit">Satuan</label>
<input id="unit" type="text" name="unit" value="{{ old('unit', $material->unit) }}" placeholder="Contoh: sisir, kg, liter, cup" required>
@error('unit') <div class="error">{{ $message }}</div> @enderror

<label for="storage_location">Lokasi Penyimpanan</label>
<input id="storage_location" type="text" name="storage_location" value="{{ old('storage_location', $material->storage_location) }}" placeholder="Contoh: Kulkas / Rak Kering">
@error('storage_location') <div class="error">{{ $message }}</div> @enderror

<label for="current_stock">Stok Saat Ini</label>
<input id="current_stock" type="number" step="0.01" min="0" name="current_stock" value="{{ old('current_stock', $material->current_stock ?? 0) }}" required>
@error('current_stock') <div class="error">{{ $message }}</div> @enderror

<label for="min_stock">Batas Minimum Stok (Peringatan Restock)</label>
<input id="min_stock" type="number" step="0.01" min="0" name="min_stock" value="{{ old('min_stock', $material->min_stock ?? 5) }}" required>
@error('min_stock') <div class="error">{{ $message }}</div> @enderror