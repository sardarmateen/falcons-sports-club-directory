<?php

use App\Http\Controllers\ListingController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;

// Dashboard: search, category filter, sort and pagination.
Route::get('/', [ListingController::class, 'index'])->name('listings.index');

// One listing with its reviews and the review form ({listing:slug} = look up by slug).
Route::get('/listings/{listing:slug}', [ListingController::class, 'show'])->name('listings.show');

// Review submission.
Route::post('/listings/{listing:slug}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
