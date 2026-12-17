<label>Nama hadiah</label><input name="name" value="{{ old('name', $item->name) }}" required>
<label>Deskripsi</label><textarea name="description" rows="2">{{ old('description', $item->description) }}</textarea>
<div class="grid g2">
    <div><label>Biaya (poin)</label><input type="number" min="1" name="points_cost" value="{{ old('points_cost', $item->points_cost) }}" required></div>
    <div><label>Stok</label><input type="number" min="0" name="stock" value="{{ old('stock', $item->stock) }}" required></div>
</div>
<label>URL gambar (opsional)</label><input type="url" name="image_url" value="{{ old('image_url', $item->image_url) }}" placeholder="https://...">
<label class="check"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active))> Aktif (tampil di katalog warga)</label>
<p><button class="btn">Simpan</button> <a class="btn alt" href="{{ route('admin.reward-items.index') }}">Batal</a></p>
