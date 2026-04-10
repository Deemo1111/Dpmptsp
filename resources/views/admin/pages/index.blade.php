@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Halaman</h2><p>Kelola halaman profil dan konten statis website.</p></div><a href="{{ route('admin.pages.create') }}" class="button green">Tambah Halaman</a></div>
@include('admin.partials.flash')
<div class="panel">
<table>
<thead><tr><th>Judul</th><th>Status</th><th>Publish</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($pages as $page)
<tr>
<td>{{ $page->title }}<div class="helper">/halaman/{{ $page->slug }}</div></td>
<td><span class="badge {{ $page->status === 'published' ? 'success' : 'warn' }}">{{ $page->status }}</span></td>
<td>{{ optional($page->published_at)->format('d M Y H:i') ?? '-' }}</td>
<td><div class="table-actions"><a href="{{ route('admin.pages.edit', $page) }}" class="button secondary">Edit</a><form method="POST" action="{{ route('admin.pages.destroy', $page) }}">@csrf @method('DELETE')<button type="submit" class="button danger" onclick="return confirm('Hapus halaman ini?')">Hapus</button></form></div></td>
</tr>
@empty
<tr><td colspan="4">Belum ada halaman.</td></tr>
@endforelse
</tbody></table>
<div style="margin-top:18px;">{{ $pages->links() }}</div>
</div>
@include('admin.partials.shell-end')
@endsection
