@php($title = 'Berita - '.$siteName)
@extends('layouts.app')

@section('content')
    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <div class="section-tag">Publikasi</div>
                    <h1 class="section-title">Berita DPMPTSP</h1>
                    <p class="section-desc">Daftar berita yang sudah dipublikasikan oleh admin melalui panel CMS.</p>
                </div>
            </div>

            @if ($newsItems->isEmpty())
                <div class="empty">Belum ada berita yang dipublikasikan.</div>
            @else
                <div class="grid-3">
                    @foreach ($newsItems as $item)
                        <a href="{{ route('news.show', $item->slug) }}" class="news-card">
                            <img src="{{ $item->coverImageUrl() ?: asset('images/berita-2.jpg') }}" alt="{{ $item->title }}" class="news-thumb">
                            <div class="news-body">
                                <div class="news-date">{{ optional($item->published_at)->translatedFormat('d F Y') ?? '-' }}</div>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit($item->excerpt, 160) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
                <div style="margin-top: 28px;">{{ $newsItems->links() }}</div>
            @endif
        </div>
    </section>
@endsection
