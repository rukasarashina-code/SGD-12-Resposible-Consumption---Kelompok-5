@php($item = $rewardItem ?? null)

<div class="field">
    <label for="name">Nama Reward</label>
    <input type="text" id="name" name="name" value="{{ old('name', $item?->name) }}" required>
</div>

<div class="field">
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" rows="4">{{ old('description', $item?->description) }}</textarea>
</div>

<div class="field">
    <label for="points_cost">Biaya Poin</label>
    <input type="number" id="points_cost" name="points_cost" min="1" value="{{ old('points_cost', $item?->points_cost) }}" required>
</div>

<div class="field">
    <label for="stock">Stok</label>
    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $item?->stock ?? 0) }}" required>
</div>

<div class="field">
    <label for="image_url">URL Gambar (opsional)</label>
    <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $item?->image_url) }}">
</div>

<div class="field">
    <label>
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item?->is_active ?? true))>
        Aktif (bisa ditukarkan)
    </label>
</div>
