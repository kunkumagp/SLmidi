<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = [
            ['name' => 'Traditional Music', 'slug' => 'traditional-music', 'name_si' => 'ජන සංගීතය', 'name_en' => 'Traditional Music', 'name_hi' => 'पारंपरिक संगीत', 'sort_order' => 1],
            ['name' => 'Film Songs', 'slug' => 'film-songs', 'name_si' => 'චිත්‍රපට ගීත', 'name_en' => 'Film Songs', 'name_hi' => 'फ़िल्मी गीत', 'sort_order' => 2],
            ['name' => 'Pop Music', 'slug' => 'pop-music', 'name_si' => 'පොප් සංගීතය', 'name_en' => 'Pop Music', 'name_hi' => 'पॉप संगीत', 'sort_order' => 3],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category + ['is_active' => true]);
        }

        $this->call(ArtistSeeder::class);
        $this->call(MidiSongSeeder::class);
    }
}
