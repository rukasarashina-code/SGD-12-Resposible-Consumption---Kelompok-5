<label>Nama kategori</label><input name="name" value="{{ old('name', $category->name) }}" required>
<label>Deskripsi</label><textarea name="description" rows="2">{{ old('description', $category->description) }}</textarea>
<div class="grid g2">
    <div><label>Harga per kg (Rp)</label><input type="number" min="0" name="price_per_kg" value="{{ old('price_per_kg', $category->price_per_kg) }}" required></div>
    <div><label>Poin per kg</label><input type="number" min="0" name="points_per_kg" value="{{ old('points_per_kg', $category->points_per_kg) }}" required></div>
</div>
<label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> Aktif (dapat dipilih warga)</label>
<p><button class="btn">Simpan</button> <a class="btn alt" href="{{ route('waste-categories.index') }}">Batal</a></p>
