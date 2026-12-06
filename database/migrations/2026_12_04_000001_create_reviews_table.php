<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
            // 1 to 5. Also enforced by a CHECK constraint below, not only by the form.
            $table->unsignedTinyInteger('rating');
            // Required: no nullable() here, so the database rejects a missing comment.
            $table->string('comment', 500);
            // Marks rows created by the seeder so nobody mistakes them for real data.
            $table->boolean('is_sample_data')->default(false);
            $table->timestamps();

            // One review per user per listing.
            $table->unique(['listing_id', 'user_id']);
            $table->index('rating');
        });

        // CHECK constraint: the rule holds even if something writes to the table
        // outside the form (tinker, a seeder, raw SQL). Laravel has no schema
        // builder method for it, so it is added with a raw statement.
        // MySQL 8.0.16+, MariaDB 10.2+ and PostgreSQL enforce it. SQLite is skipped.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb', 'pgsql'], true)) {
            DB::statement(
                'ALTER TABLE reviews ADD CONSTRAINT reviews_rating_between_1_and_5 CHECK (rating BETWEEN 1 AND 5)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
