<?php

namespace App\Http\Controllers;

use App\Models\News;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PublicNewsController extends Controller
{
    public function index()
    {
        $newsItems = News::query()
            ->published()
            ->latest('published_at')
            ->latest()
            ->paginate(9);

        return $this->renderPublic('public.news.index', [
            'newsItems' => $newsItems,
        ]);
    }

    public function show(string $slug)
    {
        $news = News::query()
            ->published()
            ->where('slug', $slug)
            ->first();

        if (! $news) {
            throw new NotFoundHttpException();
        }

        $relatedNews = News::query()
            ->published()
            ->whereKeyNot($news->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return $this->renderPublic('public.news.show', [
            'news' => $news,
            'relatedNews' => $relatedNews,
        ]);
    }
}
