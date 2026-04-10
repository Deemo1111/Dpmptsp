@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Popup Homepage</h2><p>Kelola slideshow popup yang tampil saat homepage pertama kali dibuka.</p></div><a href="{{ route('admin.popup-settings.create') }}" class="button green">Tambah Popup</a></div>
@include('admin.partials.flash')
<div class="panel">
<table>
<thead><tr><th>Popup</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($popupItems as $item)
<tr>
<td>
    <div style="display:flex;gap:14px;align-items:flex-start;">
        @if($item->image_path)
        <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}" style="width:110px;height:72px;object-fit:cover;border-radius:12px;border:1px solid var(--border);flex-shrink:0;">
        @endif
        <div>
            <strong>{{ $item->title }}</strong>
            <div class="helper">{{ $item->image_path ?: 'Belum ada gambar' }}</div>
        </div>
    </div>
</td>
<td><span class="badge {{ $item->is_active ? 'success' : 'muted' }}">{{ $item->is_active ? 'aktif' : 'nonaktif' }}</span></td>
<td>{{ $item->sort_order }}</td>
<td><div class="table-actions"><a href="{{ route('admin.popup-settings.edit', $item) }}" class="button secondary">Edit</a><form method="POST" action="{{ route('admin.popup-settings.destroy', $item) }}">@csrf @method('DELETE')<button type="submit" class="button danger" onclick="return confirm('Hapus popup ini?')">Hapus</button></form></div></td>
</tr>
@empty
<tr><td colspan="4">Belum ada popup.</td></tr>
@endforelse
</tbody></table>
<div style="margin-top:18px;">{{ $popupItems->links() }}</div>
</div>
@include('admin.partials.shell-end')
@endsection
