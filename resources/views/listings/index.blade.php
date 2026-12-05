@extends('layouts.app')

@section('content')
    <form method="GET" action="{{ route('listings.index') }}" class="filters">
        <div>
            <label for="q">Search by name</label>
            <input type="text" id="q" name="q" value="{{ $q }}" placeholder="e.g. Cricket">
        </div>
        <div>
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategory === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sort">Sort by</label>
            <select id="sort" name="sort">
                <option value="name" @selected($sort === 'name')>Name (A to Z)</option>
                <option value="rating_desc" @selected($sort === 'rating_desc')>Rating (high to low)</option>
                <option value="rating_asc" @selected($sort === 'rating_asc')>Rating (low to high)</option>
            </select>
        </div>
        <div class="actions">
            <button type="submit" class="btn">Apply</button>
            <a href="{{ route('listings.index') }}" class="btn secondary">Reset</a>
        </div>
    </form>

    @if ($errors->any())
        <div class="notice">Please check the search and filter values and try again.</div>
    @endif

    <p class="results">
        {{ $listings->total() }} {{ \Illuminate\Support\Str::plural('result', $listings->total()) }}
        @if ($listings->total() > 0)
            &middot; showing {{ $listings->firstItem() }} to {{ $listings->lastItem() }}
        @endif
    </p>

    @if ($listings->isEmpty())
        <p class="empty">No listings match your search. Try a different name or category.</p>
    @else
        <div class="grid">
            @foreach ($listings as $listing)
                <article class="card">
                    <span class="badge">{{ $listing->category->name }}</span>
                    <h2><a href="{{ route('listings.show', $listing) }}">{{ $listing->name }}</a></h2>
                    <p>{{ $listing->short_description }}</p>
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
                </article>
            @endforeach
        </div>

        @if ($listings->hasPages())
            <nav class="pager" aria-label="Pagination">
                @if ($listings->onFirstPage())
                    <span class="disabled">&laquo; Previous</span>
                @else
                    <a href="{{ $listings->previousPageUrl() }}">&laquo; Previous</a>
                @endif

                <span class="muted">Page {{ $listings->currentPage() }} of {{ $listings->lastPage() }}</span>

                @if ($listings->hasMorePages())
                    <a href="{{ $listings->nextPageUrl() }}">Next &raquo;</a>
                @else
                    <span class="disabled">Next &raquo;</span>
                @endif
            </nav>
        @endif
    @endif
@endsection
