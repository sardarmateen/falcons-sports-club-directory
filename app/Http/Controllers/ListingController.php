<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'sort' => ['nullable', 'in:name,rating_desc,rating_asc'],
        ]);

        $q = trim($filters['q'] ?? '');
        $sort = $filters['sort'] ?? 'name';

        $listings = Listing::query()
            // One extra query loads all categories (no query inside the loop).
            ->with('category')
            // The average rating and review count are calculated by the database
            // inside this same query (reviews_avg_rating, reviews_count).
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('name', 'like', '%' . addcslashes($q, '%_\\') . '%');
            })
            ->when(! empty($filters['category']), function ($query) use ($filters) {
                $query->where('category_id', $filters['category']);
            })
            // Listings without reviews (NULL average) always go last.
            ->when($sort === 'rating_desc', function ($query) {
                $query->orderByRaw('reviews_avg_rating IS NULL')
                    ->orderByDesc('reviews_avg_rating')
                    ->orderByDesc('reviews_count');
            })
            ->when($sort === 'rating_asc', function ($query) {
                $query->orderByRaw('reviews_avg_rating IS NULL')
                    ->orderBy('reviews_avg_rating')
                    ->orderByDesc('reviews_count');
            })
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString(); // keeps q, category and sort on the page links

        $categories = Category::orderBy('name')->get();

        return view('listings.index', [
            'listings' => $listings,
            'categories' => $categories,
            'q' => $q,
            'selectedCategory' => $filters['category'] ?? null,
            'sort' => $sort,
        ]);
    }

    public function show(Listing $listing): View
    {
        $listing->load('category')
            ->loadAvg('reviews', 'rating')
            ->loadCount('reviews');

        $reviews = $listing->reviews()->with('user')->latest()->get();

        return view('listings.show', compact('listing', 'reviews'));
    }
}
