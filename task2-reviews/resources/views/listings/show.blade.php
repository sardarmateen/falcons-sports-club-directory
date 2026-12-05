@extends('layouts.app')

@section('title', $listing->name . ' - Falcons Sports Club Directory')

@section('content')
    <p><a href="{{ route('listings.index') }}">&laquo; Back to directory</a></p>

    <section class="panel">
        <span class="badge">{{ $listing->category->name }}</span>
        <h2 style="margin:0 0 6px;">{{ $listing->name }}</h2>
        <p class="muted" style="margin:0 0 8px;">{{ $listing->short_description }}</p>
        @if ($listing->description)
            <p style="margin:0 0 8px;">{{ $listing->description }}</p>
        @endif
        @if ($listing->location)
            <div class="loc">{{ $listing->location }}</div>
        @endif
        <div class="rating">
            @if ($listing->reviews_count > 0)
                <span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round($listing->reviews_avg_rating)) }}{{ str_repeat('☆', 5 - (int) round($listing->reviews_avg_rating)) }}</span>
                <strong>{{ number_format($listing->reviews_avg_rating, 1) }}</strong>
                <span class="muted">({{ $listing->reviews_count }} {{ \Illuminate\Support\Str::plural('review', $listing->reviews_count) }})</span>
            @else
                <span class="muted">No reviews yet</span>
            @endif
        </div>
    </section>

    <section class="panel">
        <h3 style="margin-top:0;">Reviews</h3>
        @forelse ($reviews as $review)
            <div class="review">
                <span class="stars" aria-hidden="true">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</span>
                <strong>{{ $review->user->name }}</strong>
                <span class="muted">&middot; {{ $review->created_at->format('d M Y') }}</span>
                @if ($review->comment)
                    <p style="margin:4px 0 0;">{{ $review->comment }}</p>
                @endif
            </div>
        @empty
            <p class="muted" style="margin:0;">No reviews yet. Be the first to write one.</p>
        @endforelse
    </section>

    <section class="panel">
        <h3 style="margin-top:0;">Write a review</h3>
        <form method="POST" action="{{ route('reviews.store', $listing) }}">
            @csrf

            <div class="field">
                <label for="name">Your name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="80">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="email">Your email (not shown publicly)</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="150">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="rating">Rating</label>
                <select id="rating" name="rating" required>
                    <option value="">Choose...</option>
                    @for ($r = 5; $r >= 1; $r--)
                        <option value="{{ $r }}" @selected((string) old('rating') === (string) $r)>{{ $r }} {{ \Illuminate\Support\Str::plural('star', $r) }}</option>
                    @endfor
                </select>
                @error('rating') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="comment">Comment (optional)</label>
                <textarea id="comment" name="comment" maxlength="500">{{ old('comment') }}</textarea>
                @error('comment') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Submit review</button>
        </form>
    </section>
@endsection
