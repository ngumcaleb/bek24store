<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use App\Support\StorefrontCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StorefrontSettingsController extends Controller
{
    public function edit()
    {
        $heroBackgroundPath = StoreSetting::query()->whereKey('hero_background')->value('value');
        $heroBackgroundUrl = $heroBackgroundPath ? Storage::disk('r2')->url($heroBackgroundPath) : null;

        return view('admin.storefront.settings', compact('heroBackgroundPath', 'heroBackgroundUrl'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'hero_background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_hero_background' => ['nullable', 'boolean'],
        ]);

        $setting = StoreSetting::query()->whereKey('hero_background')->first();
        $oldPath = $setting?->value;

        if ($request->boolean('remove_hero_background') && ! $request->hasFile('hero_background')) {
            if ($oldPath) {
                Storage::disk('r2')->delete($oldPath);
            }

            $setting?->delete();
            StorefrontCache::forgetHeroBackground();

            return to_route('admin.storefront.edit')->with('success', 'The hero will use the featured product image again.');
        }

        if ($request->hasFile('hero_background')) {
            $path = $request->file('hero_background')->store('storefront', 'r2');

            if (! $path) {
                return back()->withErrors(['hero_background' => 'The image could not be saved to Cloudflare R2. Please try again.'])->withInput();
            }

            StoreSetting::query()->updateOrCreate(
                ['key' => 'hero_background'],
                ['value' => $path],
            );
            StorefrontCache::forgetHeroBackground();

            if ($oldPath && $oldPath !== $path) {
                Storage::disk('r2')->delete($oldPath);
            }
        }

        return to_route('admin.storefront.edit')->with('success', 'Hero background saved.');
    }
}
