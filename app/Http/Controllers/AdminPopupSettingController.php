<?php

namespace App\Http\Controllers;

use App\Models\PopupSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminPopupSettingController extends Controller
{
    public function index(): View
    {
        return view('admin.popup-settings.index', [
            'popupItems' => PopupSetting::query()->ordered()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('admin.popup-settings.create', [
            'popupSetting' => new PopupSetting([
                'sort_order' => (int) PopupSetting::query()->max('sort_order') + 1,
                'is_active' => false,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        PopupSetting::create($this->payload($request, $validated));

        return redirect()->route('admin.popup-settings.index')->with('status', 'Popup berhasil dibuat.');
    }

    public function edit(PopupSetting $popupSetting): View
    {
        return view('admin.popup-settings.edit', compact('popupSetting'));
    }

    public function update(Request $request, PopupSetting $popupSetting): RedirectResponse
    {
        $validated = $this->validateRequest($request);

        $popupSetting->update($this->payload($request, $validated, $popupSetting));

        return redirect()->route('admin.popup-settings.index')->with('status', 'Popup berhasil diperbarui.');
    }

    public function destroy(PopupSetting $popupSetting): RedirectResponse
    {
        if ($popupSetting->image_path) {
            Storage::disk('public')->delete($popupSetting->image_path);
        }

        $popupSetting->delete();

        return redirect()->route('admin.popup-settings.index')->with('status', 'Popup berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }

    private function payload(Request $request, array $validated, ?PopupSetting $popupSetting = null): array
    {
        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        if ($request->hasFile('image')) {
            if ($popupSetting?->image_path) {
                Storage::disk('public')->delete($popupSetting->image_path);
            }

            $validated['image_path'] = $request->file('image')->store('popup-settings', 'public');
        }

        unset($validated['image']);

        return $validated;
    }
}
