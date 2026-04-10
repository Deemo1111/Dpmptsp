@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Menu</h2><p>Kelola menu utama dan sub-menu maksimal dua level.</p></div><a href="{{ route('admin.menus.create') }}" class="button green">Tambah Menu</a></div>
@include('admin.partials.flash')
<div class="panel">
<table>
<thead><tr><th>Judul</th><th>Parent</th><th>Tipe</th><th>Status</th><th>Urutan</th><th>Aksi</th></tr></thead>
<tbody>
@forelse($menus as $menu)
<tr>
<td>{{ $menu->title }}<div class="helper">/{{ $menu->slug }}</div></td>
<td>{{ $menu->parent?->title ?? 'Menu utama' }}</td>
<td>{{ $menu->type }}</td>
<td><span class="badge {{ $menu->is_active ? 'success' : 'muted' }}">{{ $menu->is_active ? 'aktif' : 'nonaktif' }}</span></td>
<td>{{ $menu->sort_order }}</td>
<td><div class="table-actions"><a href="{{ route('admin.menus.edit', $menu) }}" class="button secondary">Edit</a><form method="POST" action="{{ route('admin.menus.destroy', $menu) }}">@csrf @method('DELETE')<button type="submit" class="button danger" onclick="return confirm('Hapus menu ini?')">Hapus</button></form></div></td>
</tr>
@empty
<tr><td colspan="6">Belum ada menu.</td></tr>
@endforelse
</tbody></table>
</div>
@include('admin.partials.shell-end')
@endsection
