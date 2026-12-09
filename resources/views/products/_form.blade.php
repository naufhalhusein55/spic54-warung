<label for="sku">Kode SKU Menu</label>
<input id="sku" type="text" name="sku" value="{{ old('sku', $product->sku) }}" placeholder="Contoh: MNU-001" required>
@error('sku') <div class="error">{{ $message }}</div> @enderror

<label for="name">Nama Menu</label>
<input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" placeholder="Contoh: Es Pisang Ijo" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

<label for="price">Harga Jual (Rp)</label>
<input id="price" type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price ?? 0) }}" required>
@error('price') <div class="error">{{ $message }}</div> @enderror

<label for="ready_stock">Stok Siap Jual (Porsi)</label>
<input id="ready_stock" type="number" min="0" name="ready_stock" value="{{ old('ready_stock', $product->ready_stock ?? 0) }}" required>
@error('ready_stock') <div class="error">{{ $message }}</div> @enderror

<label for="image">Foto Menu (JPG/PNG/WEBP, maks 2MB)</label>
<input id="image" type="file" name="image" accept="image/*">
@error('image') <div class="error">{{ $message }}</div> @enderror

@if ($product->image)
    <div style="margin-top: 10px;">
        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="width: 110px; height: 110px; object-fit: cover; border-radius: 8px; border: 1px solid var(--line);">
    </div>
@endif

<label style="display: inline-flex; align-items: center; gap: 8px; margin-top: 14px;">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} style="width: auto;">
    Menu Aktif Dijual
</label>