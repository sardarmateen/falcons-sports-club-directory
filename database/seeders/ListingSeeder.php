<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Listing;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * SAMPLE DATA ONLY.
 * Every row below is invented by this script. No real people, teams or places.
 * Each row is flagged is_sample_data = true.
 */
class ListingSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $sports = ['Cricket', 'Football', 'Badminton', 'Basketball', 'Hockey', 'Volleyball', 'Table Tennis', 'Squash'];
        $levels = ['Juniors', 'Seniors', 'Women', 'Masters'];
        $locations = ['Main Ground', 'North Hall', 'East Courts', 'Club House', 'Riverside Field'];

        $rows = [];

        // 10 teams, generated from sport + level combinations.
        $i = 0;
        foreach ($sports as $sport) {
            foreach ($levels as $level) {
                if ($i >= 10) {
                    break 2;
                }
                $rows[] = [
                    'category' => 'Teams',
                    'name' => "Falcons {$sport} {$level}",
                    'short' => "{$level} {$sport} squad open to new members.",
                    'long' => "Sample team. Trains weekly at the {$locations[$i % count($locations)]}. Beginners are welcome.",
                    'location' => $locations[$i % count($locations)],
                ];
                $i++;
            }
        }

        // 8 coaches, generated from invented first names + specialties.
        $firstNames = ['Ayaan', 'Sana', 'Hamza', 'Mehak', 'Daniyal', 'Iqra', 'Bilal', 'Hira'];
        $lastNames = ['Rauf', 'Imtiaz', 'Farooq', 'Latif', 'Nawaz', 'Shams', 'Qadir', 'Mirza'];
        foreach ($firstNames as $k => $first) {
            $sport = $sports[$k % count($sports)];
            $rows[] = [
                'category' => 'Coaches',
                'name' => "Coach {$first} {$lastNames[$k]}",
                'short' => "{$sport} coach for all age groups.",
                'long' => 'Sample coach profile (not a real person). Runs evening sessions and trial days.',
                'location' => $locations[$k % count($locations)],
            ];
        }

        // 6 facilities.
        $facilities = [
            ['Main Cricket Ground', 'Turf pitch with floodlights and a scoreboard.'],
            ['Indoor Sports Hall', 'Badminton, table tennis and volleyball under one roof.'],
            ['Football Pitch A', 'Full-size grass pitch with changing rooms.'],
            ['Basketball Court', 'Outdoor court with night lighting.'],
            ['Squash Courts', 'Two glass-backed courts, rackets for hire.'],
            ['Club House Cafe', 'Snacks, tea and a quiet area for members.'],
        ];
        foreach ($facilities as $k => [$name, $short]) {
            $rows[] = [
                'category' => 'Facilities',
                'name' => $name,
                'short' => $short,
                'long' => 'Sample facility. Booking through the club desk.',
                'location' => $locations[$k % count($locations)],
            ];
        }

        foreach ($rows as $row) {
            Listing::updateOrCreate(
                ['slug' => Str::slug($row['name'])],
                [
                    'category_id' => $categories[$row['category']],
                    'name' => $row['name'],
                    'short_description' => $row['short'],
                    'description' => $row['long'],
                    'location' => $row['location'],
                    'is_sample_data' => true,
                ]
            );
        }
    }
}
