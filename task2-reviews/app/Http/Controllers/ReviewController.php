<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:150'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ]);

        // There is no login in this project yet, so a reviewer is identified by
        // email. A user row is created the first time an email is seen.
        $user = User::firstOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'password' => Hash::make(Str::random(32)),
            ]
        );

        $alreadyReviewed = Review::where('listing_id', $listing->id)
            ->where('user_id', $user->id)
            ->exists();

        if ($alreadyReviewed) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'This email has already reviewed this listing.']);
        }

        Review::create([
            'listing_id' => $listing->id,
            'user_id' => $user->id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
            'is_sample_data' => false,
        ]);

        return redirect()
            ->route('listings.show', $listing)
            ->with('status', 'Thank you! Your review has been added.');
    }
}
