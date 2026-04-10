<div class="field">
    <label for="title">Judul Berita</label>
    <input id="title" name="title" value="{{ old('title', $news->title) }}" required>
</div>
<div class="form-grid">
    <div class="field">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" value="{{ old('slug', $news->slug) }}" required>
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="draft" @selected(old('status', $news->status) === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $news->status) === 'published')>Published</option>
        </select>
    </div>
</div>
<div class="form-grid">
    <div class="field">
        <label for="published_at">Tanggal Publish</label>
        <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', optional($news->published_at)->format('Y-m-d\TH:i')) }}">
    </div>
    <div class="field">
        <label for="cover_image">Cover Image</label>
        <input id="cover_image" type="file" name="cover_image">
        @if($news->cover_image)<div class="helper">Cover saat ini: {{ $news->cover_image }}</div>@endif
    </div>
</div>
<div class="field">
    <label for="excerpt">Excerpt (Preview berita di card)</label>
    <textarea id="excerpt" name="excerpt" required>{{ old('excerpt', $news->excerpt) }}</textarea>
</div>
<div class="field">
    <label for="content_editor">Konten Rich Text</label>
    <div class="quill-wrapper">
        <div class="quill-editor" data-quill-editor="content_editor"></div>
    </div>
    <textarea id="content_editor" name="content" style="display:none;">{{ old('content', $news->content) }}</textarea>
    <div class="helper">Konten akan disanitasi sebelum disimpan.</div>
</div>
