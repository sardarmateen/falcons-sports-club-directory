<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')
                ->constrained('listings')
                ->cascadeOnDelete();
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            // 1 to 5. The range is enforced when a review is submitted (validation).
            $table->unsignedTinyInteger('rating');
            $table->string('comment', 500)->nullable();
            // Marks rows created by the seeder so nobody mistakes them for real data.
            $table->boolean('is_sample_data')->default(false);
            $table->timestamps();

            // One review per user per listing.
            $table->unique(['listing_id', 'user_id']);
            $table->index('rating');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
