@php($title = 'Dashboard Admin')
@extends('layouts.admin')

@section('body')
    @include('admin.partials.shell-start')
        <div class="topbar">
            <div>
                <h2>Dashboard</h2>
                <p>Ringkasan cepat pengelolaan konten website profile DPMPTSP.</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit">Logout</button></form>
        </div>
        @include('admin.partials.flash')
        <div class="grid-4">
            <div class="stat-card"><strong>{{ $menuCount }}</strong>Total Menu</div>
            <div class="stat-card"><strong>{{ $pageCount }}</strong>Total Halaman</div>
            <div class="stat-card"><strong>{{ $draftNewsCount }}</strong>Draft Berita</div>
            <div class="stat-card"><strong>{{ $publishedNewsCount }}</strong>Berita Publish</div>
        </div>
        <div class="panel">
            <div style="display:flex;justify-content:space-between;gap:16px;align-items:center;margin-bottom:18px;">
                <div>
                    <h3 style="margin:0;color:var(--navy);">Aktivitas Berita Terbaru</h3>
                    <p style="margin:8px 0 0;color:var(--muted);">Konten yang terakhir diperbarui oleh admin.</p>
                </div>
                <a href="{{ route('admin.news.create') }}" class="button green">Tambah Berita</a>
            </div>
            <table>
                <thead><tr><th>Judul</th><th>Status</th><th>Diperbarui</th></tr></thead>
                <tbody>
                    @forelse ($recentNews as $item)
                        <tr>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge {{ $item->status === 'published' ? 'success' : 'warn' }}">{{ $item->status }}</span></td>
                            <td>{{ $item->updated_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @include('admin.partials.shell-end')
@endsection
