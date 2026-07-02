<?php

namespace App\Http\Controllers;

use App\Models\FeaturedArtisan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtisanController extends Controller
{
    /**
     * Display a specific artisan profile
     */
    public function show($slug): View
    {
        $artisan = FeaturedArtisan::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('frontend.artisan-profile', compact('artisan'));
    }

    /**
     * Display all artisans
     */
    public function index(): View
    {
        $artisans = FeaturedArtisan::active()
            ->ordered()
            ->get();

        return view('frontend.artisans', compact('artisans'));
    }
}
