<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Illuminate\View\View;

class AdminMenuController extends Controller
{
    public function index(): View
    {
        return view('admin.menus.index', [
            'menus' => Menu::query()
                ->with(['parent', 'page', 'children'])
                ->ordered()
                ->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.menus.create', [
            'menu' => new Menu(['is_active' => true, 'sort_order' => 0]),
            'parents' => Menu::query()->root()->ordered()->get(),
            'pages' => Page::query()->orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMenu($request);
        Menu::create($this->payload($validated));

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil ditambahkan.');
    }

    public function show(Menu $menu): RedirectResponse
    {
        return redirect()->route('admin.menus.edit', $menu);
    }

    public function edit(Menu $menu): View
    {
        return view('admin.menus.edit', [
            'menu' => $menu,
            'parents' => Menu::query()->root()->whereKeyNot($menu->id)->ordered()->get(),
            'pages' => Page::query()->orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Menu $menu): RedirectResponse
    {
        $validated = $this->validateMenu($request, $menu);
        $menu->update($this->payload($validated));

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu): RedirectResponse
    {
        if ($menu->children()->exists()) {
            return back()->withErrors([
                'menu' => 'Menu yang masih memiliki sub-menu tidak dapat dihapus.',
            ]);
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')->with('status', 'Menu berhasil dihapus.');
    }

    private function validateMenu(Request $request, ?Menu $menu = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('menus', 'slug')->ignore($menu?->id)],
            'parent_id' => ['nullable', 'integer', 'exists:menus,id'],
            'type' => ['required', Rule::in(['page', 'news_index', 'custom_url'])],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'],
            'custom_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        validator($validated, [])->after(function (Validator $validator) use ($validated, $menu): void {
            $parentId = $validated['parent_id'] ?? null;

            if ($parentId) {
                $parent = Menu::query()->find($parentId);

                if ($menu && $parentId === $menu->id) {
                    $validator->errors()->add('parent_id', 'Menu tidak boleh menjadi parent dirinya sendiri.');
                }

                if ($parent && $parent->parent_id) {
                    $validator->errors()->add('parent_id', 'Sub-menu hanya boleh berada di bawah menu utama.');
                }

                if ($menu && $menu->children()->exists()) {
                    $validator->errors()->add('parent_id', 'Menu yang sudah punya sub-menu tidak dapat dijadikan sub-menu.');
                }
            }

            if (($validated['type'] ?? null) === 'page' && empty($validated['page_id'])) {
                $validator->errors()->add('page_id', 'Halaman wajib dipilih untuk menu bertipe page.');
            }

            if (($validated['type'] ?? null) === 'custom_url' && empty($validated['custom_url'])) {
                $validator->errors()->add('custom_url', 'URL wajib diisi untuk menu bertipe custom URL.');
            }

            if (($validated['type'] ?? null) === 'custom_url'
                && ! empty($validated['custom_url'])
                && ! Menu::isSafeCustomUrl($validated['custom_url'])) {
                $validator->errors()->add('custom_url', 'Custom URL hanya boleh berupa http://, https://, /path, ?query, atau #anchor.');
            }
        })->validate();

        return $validated;
    }

    private function payload(array $validated): array
    {
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        if ($validated['type'] !== 'page') {
            $validated['page_id'] = null;
        }

        if ($validated['type'] !== 'custom_url') {
            $validated['custom_url'] = null;
        }

        return $validated;
    }
}
