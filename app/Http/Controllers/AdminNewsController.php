<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Support\ContentSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminNewsController extends Controller
{
    public function index(): View
    {
        return view('admin.news.index', [
            'newsItems' => News::query()->latest('updated_at')->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.news.create', [
            'news' => new News(['status' => 'draft']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', 'unique:news,slug'],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);

        News::create($this->payload($validated));

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dibuat.');
    }

    public function show(News $news): RedirectResponse
    {
        return redirect()->route('admin.news.edit', $news);
    }

    public function edit(News $news): View
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('news', 'slug')->ignore($news->id)],
            'excerpt' => ['required', 'string'],
            'content' => ['required', 'string'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
        ]);

        $news->update($this->payload($validated, $news));

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news): RedirectResponse
    {
        if ($news->cover_image) {
            Storage::disk('public')->delete($news->cover_image);
        }

        $news->delete();

        return redirect()->route('admin.news.index')->with('status', 'Berita berhasil dihapus.');
    }

    private function payload(array $validated, ?News $news = null): array
    {
        $validated['content'] = ContentSanitizer::html($validated['content']);
        $validated['published_at'] = $validated['status'] === 'published'
            ? ($validated['published_at'] ?? now())
            : null;

        if (request()->hasFile('cover_image')) {
            if ($news?->cover_image) {
                Storage::disk('public')->delete($news->cover_image);
            }

            $validated['cover_image'] = request()->file('cover_image')->store('news', 'public');
        } else {
            unset($validated['cover_image']);
        }

        return $validated;
    }
}
