@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Tambah Popup</h2><p>Tambahkan slide baru untuk popup homepage.</p></div><a href="{{ route('admin.popup-settings.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.popup-settings.store') }}" enctype="multipart/form-data" class="panel">
@csrf
@include('admin.popup-settings._form')
<button type="submit" class="button green">Simpan Popup</button>
</form>
@include('admin.partials.shell-end')
@endsection
