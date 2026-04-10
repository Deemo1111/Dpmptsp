@extends('layouts.admin')
@section('body')
@include('admin.partials.shell-start')
<div class="topbar"><div><h2>Edit Popup</h2><p>Perbarui slide popup homepage yang dipilih.</p></div><a href="{{ route('admin.popup-settings.index') }}" class="button secondary">Kembali</a></div>
@include('admin.partials.flash')
<form method="POST" action="{{ route('admin.popup-settings.update', $popupSetting) }}" enctype="multipart/form-data" class="panel">
@csrf
@method('PUT')
@include('admin.popup-settings._form')
<button type="submit" class="button green">Simpan Perubahan</button>
</form>
@include('admin.partials.shell-end')
@endsection
