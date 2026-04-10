@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Tambah Berita</h2><p>Buat draft atau publish berita baru.</p></div><a href="{{ route('admin.news.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.news.store') }}" enctype="multipart/form-data" class="panel">
@csrf
@include('admin.news._form')
<button type="submit" class="button green">Simpan Berita</button>
</form>
@include('admin.partials.shell-end')
@endsection
