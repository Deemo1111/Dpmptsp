@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Edit Berita</h2><p>Perbarui isi berita dan status publikasinya.</p></div><a href="{{ route('admin.news.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.news.update', $news) }}" enctype="multipart/form-data" class="panel">
@csrf
@method('PUT')
@include('admin.news._form')
<button type="submit" class="button green">Simpan Berita</button>
</form>
@include('admin.partials.shell-end')
@endsection
