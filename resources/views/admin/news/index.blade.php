@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Berita</h2><p>Kelola draft dan berita yang dipublikasikan ke website publik.</p></div><a href="{{ route('admin.news.create') }}" class="button green">Tambah Berita</a></div>
@include('admin.partials.flash')
<div class="panel">
<table>
<thead><tr><th>Judul</th><th>Status</th><th>Publish</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($newsItems as $item)
<tr>
<td>{{ $item->title }}<div class="helper">/berita/{{ $item->slug }}</div></td>
<td><span class="badge {{ $item->status === 'published' ? 'success' : 'warn' }}">{{ $item->status }}</span></td>
<td>{{ optional($item->published_at)->format('d M Y H:i') ?? '-' }}</td>
<td><div class="table-actions"><a href="{{ route('admin.news.edit', $item) }}" class="button secondary">Edit</a><form method="POST" action="{{ route('admin.news.destroy', $item) }}">@csrf @method('DELETE')<button type="submit" class="button danger" onclick="return confirm('Hapus berita ini?')">Hapus</button></form></div></td>
</tr>
@empty
<tr><td colspan="4">Belum ada berita.</td></tr>
@endforelse
</tbody></table>
<div style="margin-top:18px;">{{ $newsItems->links() }}</div>
</div>
@include('admin.partials.shell-end')
@endsection
