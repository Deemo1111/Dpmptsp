<div class="field">
    <label for="title">Judul Popup</label>
    <input id="title" name="title" value="{{ old('title', $popupSetting->title) }}" required>
</div>
<div class="form-grid">
    <div class="field">
        <label for="sort_order">Urutan Tampil</label>
        <input id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $popupSetting->sort_order ?? 0) }}" required>
        <div class="helper">Popup aktif akan ditampilkan dari angka urutan terkecil.</div>
    </div>
    <div class="field">
        <label for="image">Gambar Popup</label>
        <input id="image" type="file" name="image">
        @if($popupSetting->image_path)<div class="helper">Gambar saat ini: {{ $popupSetting->image_path }}</div>@endif
    </div>
</div>
@if($popupSetting->image_path)
<div class="field">
    <img src="{{ $popupSetting->imageUrl() }}" alt="{{ $popupSetting->title }}" style="max-width:380px;border-radius:16px;border:1px solid var(--border);">
</div>
@endif
<div class="field">
    <label style="display:flex;align-items:center;gap:10px;font-weight:600;">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $popupSetting->is_active)) style="width:auto;">
        Aktifkan popup di slideshow homepage
    </label>
    <div class="helper">Popup hanya akan tampil jika status aktif dan gambar tersedia.</div>
</div>
