<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\View\View;

class ListingController extends Controller
{
    public function index(): View
    {
        // with('category') loads all categories in one query (avoids N+1).
        $listings = Listing::with('category')
            ->orderBy('name')
            ->get();

        return view('listings.index', compact('listings'));
    }
}
