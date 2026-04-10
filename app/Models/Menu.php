<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Menu extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'parent_id',
        'type',
        'page_id',
        'custom_url',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', true);
    }

    #[Scope]
    protected function root(Builder $query): void
    {
        $query->whereNull('parent_id');
    }

    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order')->orderBy('title');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function url(): string
    {
        return match ($this->type) {
            'page' => $this->page ? route('pages.show', $this->page) : '#',
            'news_index' => route('news.index'),
            'custom_url' => self::isSafeCustomUrl($this->custom_url) ? $this->custom_url : '#',
            default => '#',
        };
    }

    public function isActive(): bool
    {
        if ($this->type === 'page' && $this->page && request()->routeIs('pages.show')) {
            $currentPage = request()->route('page');

            return $currentPage && (int) $currentPage->getKey() === (int) $this->page->getKey();
        }

        if ($this->type === 'news_index') {
            return request()->routeIs('news.*');
        }

        if ($this->type === 'custom_url' && is_string($this->custom_url)) {
            $url = trim($this->custom_url);

            if (Str::startsWith($url, '/')) {
                $currentPath = '/'.ltrim(request()->path(), '/');
                $targetPath = '/'.ltrim(parse_url($url, PHP_URL_PATH) ?: '', '/');

                return $currentPath === $targetPath;
            }
        }

        return false;
    }

    public function hasActiveChild(): bool
    {
        return $this->relationLoaded('children')
            && $this->children->contains(fn (self $child) => $child->isActive());
    }

    public function isCurrentOrDescendantActive(): bool
    {
        return $this->isActive() || $this->hasActiveChild();
    }

    public static function isSafeCustomUrl(?string $url): bool
    {
        if (! is_string($url)) {
            return false;
        }

        $url = trim($url);

        if ($url === '') {
            return false;
        }

        if (Str::startsWith($url, ['/', '?', '#'])) {
            return true;
        }

        if (! filter_var($url, FILTER_VALIDATE_URL)) {
            return false;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true);
    }
}

