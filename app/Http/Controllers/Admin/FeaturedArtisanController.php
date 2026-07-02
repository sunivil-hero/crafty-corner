<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeaturedArtisan;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FeaturedArtisanController extends Controller
{
    /**
     * Display a listing of featured artisans
     */
    public function index(): View
    {
        $artisans = FeaturedArtisan::orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.artisans.index', compact('artisans'));
    }

    /**
     * Show the form for creating a new artisan
     */
    public function create(): View
    {
        return view('admin.artisans.create');
    }

    /**
     * Store a newly created artisan
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'experience' => 'required|string|max:50',
            'description' => 'required|string',
            'product_count' => 'required|integer|min:0',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Generate slug
        $validated['slug'] = Str::slug($validated['name']);
        $counter = 1;
        while (FeaturedArtisan::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . $counter;
            $counter++;
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $filename = 'artisan_' . $validated['slug'] . '_' . time() . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $path = $request->file('profile_photo')->storeAs('artisans', $filename, 'public');
            $validated['profile_photo'] = $path;
        }

        $validated['is_active'] = $request->boolean('is_active', true);

        FeaturedArtisan::create($validated);

        return redirect()->route('admin.artisans.index')
            ->with('success', 'Featured artisan created successfully!');
    }

    /**
     * Show the form for editing the specified artisan
     */
    public function edit(FeaturedArtisan $artisan): View
    {
        return view('admin.artisans.edit', compact('artisan'));
    }

    /**
     * Update the specified artisan
     */
    public function update(Request $request, FeaturedArtisan $artisan): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'specialty' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'experience' => 'required|string|max:50',
            'description' => 'required|string',
            'product_count' => 'required|integer|min:0',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Update slug if name changed
        if ($validated['name'] !== $artisan->name) {
            $baseSlug = Str::slug($validated['name']);
            $slug = $baseSlug;
            $counter = 1;
            while (FeaturedArtisan::where('slug', $slug)->where('id', '!=', $artisan->id)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo
            if ($artisan->profile_photo && Storage::disk('public')->exists($artisan->profile_photo)) {
                Storage::disk('public')->delete($artisan->profile_photo);
            }
            
            // Store new photo
            $filename = 'artisan_' . ($validated['slug'] ?? $artisan->slug) . '_' . time() . '.' . $request->file('profile_photo')->getClientOriginalExtension();
            $path = $request->file('profile_photo')->storeAs('artisans', $filename, 'public');
            $validated['profile_photo'] = $path;
        }

        $validated['is_active'] = $request->boolean('is_active', $artisan->is_active);

        $artisan->update($validated);

        return redirect()->route('admin.artisans.index')
            ->with('success', 'Featured artisan updated successfully!');
    }

    /**
     * Remove the specified artisan
     */
    public function destroy(FeaturedArtisan $artisan): RedirectResponse
    {
        // Delete profile photo
        if ($artisan->profile_photo && Storage::disk('public')->exists($artisan->profile_photo)) {
            Storage::disk('public')->delete($artisan->profile_photo);
        }

        $name = $artisan->name;
        $artisan->delete();

        return redirect()->route('admin.artisans.index')
            ->with('success', 'Featured artisan "' . $name . '" deleted successfully!');
    }
}
