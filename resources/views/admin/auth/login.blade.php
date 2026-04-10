@extends('layouts.admin')

@section('body')
    <div class="login-wrap">
        <form method="POST" action="{{ route('admin.login.store') }}" class="login-card">
            @csrf
            <h1>Admin CMS DPMPTSP</h1>
            <p>Masuk untuk mengelola menu, halaman profil, dan berita website DPMPTSP Kabupaten Kediri.</p>
            @include('admin.partials.flash')
            @if (! empty($lockoutSeconds))
                <div class="alert error" data-lockout-alert data-lockout-seconds="{{ $lockoutSeconds }}">
                    Terlalu banyak percobaan login. Coba lagi dalam <span data-lockout-text></span>.
                </div>
            @endif
            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" required>
            </div>
            <div class="field">
                <label style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                    <input type="checkbox" name="remember" value="1" style="width: auto;"> Ingat saya
                </label>
            </div>
            <button type="submit" class="button green" style="width: 100%;">Masuk</button>
        </form>
    </div>
@endsection
