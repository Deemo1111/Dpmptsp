@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Edit Halaman</h2><p>Perbarui konten halaman statis.</p></div><a href="{{ route('admin.pages.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.pages.update', $page) }}" enctype="multipart/form-data" class="panel">
@csrf
@method('PUT')
@include('admin.pages._form')
<button type="submit" class="button green">Simpan Halaman</button>
</form>
@include('admin.partials.shell-end')
@endsection
