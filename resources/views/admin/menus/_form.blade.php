<div class="field">
    <label for="title">Judul Menu</label>
    <input id="title" name="title" value="{{ old('title', $menu->title) }}" required>
</div>
<div class="form-grid">
    <div class="field">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" value="{{ old('slug', $menu->slug) }}" required>
    </div>
    <div class="field">
        <label for="sort_order">Urutan</label>
        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $menu->sort_order ?? 0) }}">
    </div>
</div>
<div class="form-grid">
    <div class="field">
        <label for="parent_id">Menu Induk</label>
        <select id="parent_id" name="parent_id">
            <option value="">Menu Utama</option>
            @foreach ($parents as $parent)
                <option value="{{ $parent->id }}" @selected((string) old('parent_id', $menu->parent_id) === (string) $parent->id)>{{ $parent->title }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="type">Tipe Menu</label>
        <select id="type" name="type" data-menu-type>
            <option value="page" @selected(old('type', $menu->type) === 'page')>Halaman</option>
            <option value="news_index" @selected(old('type', $menu->type) === 'news_index')>Daftar Berita</option>
            <option value="custom_url" @selected(old('type', $menu->type) === 'custom_url')>Custom URL</option>
        </select>
    </div>
</div>
<div class="field" data-when-type="page">
    <label for="page_id">Halaman</label>
    <select id="page_id" name="page_id">
        <option value="">Pilih Halaman</option>
        @foreach ($pages as $page)
            <option value="{{ $page->id }}" @selected((string) old('page_id', $menu->page_id) === (string) $page->id)>{{ $page->title }}</option>
        @endforeach
    </select>
</div>
<div class="field" data-when-type="custom_url">
    <label for="custom_url">Custom URL</label>
    <input id="custom_url" name="custom_url" value="{{ old('custom_url', $menu->custom_url) }}">
</div>
<div class="field">
    <label style="display:flex;align-items:center;gap:10px;font-weight:600;">
        <input type="checkbox" name="is_active" value="1" style="width:auto;" @checked(old('is_active', $menu->is_active))> Menu aktif
    </label>
</div>
