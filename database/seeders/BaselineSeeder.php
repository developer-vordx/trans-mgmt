<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Locale, Tag};

class BaselineSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Locales
        Locale::insert([
            ['code' => 'en', 'name' => 'English', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'fr', 'name' => 'French', 'created_at' => now(), 'updated_at' => now()],
            ['code' => 'es', 'name' => 'Spanish', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // Tags
        Tag::insert([
            ['name' => 'Web', 'slug' => 'web', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Mobile', 'slug' => 'mobile', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Desktop', 'slug' => 'desktop', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
