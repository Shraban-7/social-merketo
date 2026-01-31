<?php

namespace Database\Seeders;

use App\Models\ContentCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContentCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Comedy',
            'Entertainment',
            'News and politics',
            'Education',
            'Science and technology',
            'Sports',
            'Travel',
            'Video Game',
            'People and blogs',
            'Animation',
            'Autos and vehicles',
            'Music',
            'Pets and Animals',
        ];

        foreach($categories as $category) {
            ContentCategory::create([
                'name' => $category
            ]);
        }
    }
}
