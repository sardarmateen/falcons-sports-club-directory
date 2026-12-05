<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * SAMPLE DATA ONLY.
 * These are invented members (name "Sample Member N", email @example.test).
 * They are not real people and cannot receive email.
 */
class UserSeeder extends Seeder
{
    public const COUNT = 8;

    public function run(): void
    {
        for ($n = 1; $n <= self::COUNT; $n++) {
            User::updateOrCreate(
                ['email' => "member{$n}@example.test"],
                [
                    'name' => "Sample Member {$n}",
                    'password' => Hash::make('sample-password'),
                ]
            );
        }
    }
}
