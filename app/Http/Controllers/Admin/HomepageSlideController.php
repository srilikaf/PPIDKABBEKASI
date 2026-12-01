<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HomepageSlideController extends Controller
{
    public function index()
    {
        $slides = HomepageSlide::ordered()->get();

        return view('admin.homepage.slides.index', compact('slides'));
    }

    public function create()
    {
        return view('admin.homepage.slides.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link_url' => 'nullable|url|max:255',
            'button_text' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['image'] = $request->file('image')
            ->store('homepage-slides', 'public');

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        HomepageSlide::create($validated);

        return redirect()
            ->route('admin.homepage.slides.index')
            ->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit(HomepageSlide $slide)
    {
        return view('admin.homepage.slides.edit', compact('slide'));
    }

    public function update(Request $request, HomepageSlide $slide)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'link_url' => 'nullable|url|max:255',
            'button_text' => 'nullable|string|max:100',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if ($slide->image) {
                Storage::disk('public')->delete($slide->image);
            }

            $validated['image'] = $request->file('image')
                ->store('homepage-slides', 'public');
        }

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $slide->update($validated);

        return redirect()
            ->route('admin.homepage.slides.index')
            ->with('success', 'Slider berhasil diperbarui.');
    }

    public function destroy(HomepageSlide $slide)
    {
        if ($slide->image) {
            Storage::disk('public')->delete($slide->image);
        }

        $slide->delete();

        return redirect()
            ->route('admin.homepage.slides.index')
            ->with('success', 'Slider berhasil dihapus.');
    }
}