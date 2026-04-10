@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Edit Menu</h2><p>Perbarui struktur navigasi website.</p></div><a href="{{ route('admin.menus.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.menus.update', $menu) }}" class="panel">
@csrf
@method('PUT')
@include('admin.menus._form')
<button type="submit" class="button green">Simpan Menu</button>
</form>
@include('admin.partials.shell-end')
@endsection
