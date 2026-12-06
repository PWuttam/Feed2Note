<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feed;  // ← モデルを利用

class FeedsTableSeeder extends Seeder
{
    public function run(): void
    {
        $feeds = [
            [
                'title' => 'TechCrunch Example Article',
                'link' => 'https://techcrunch.com/example-1',
                'source' => 'TechCrunch',
                'published_at' => now(),
            ],
            [
                'title' => 'The Verge Example Article',
                'link' => 'https://theverge.com/example-2',
                'source' => 'The Verge',
                'published_at' => now(),
            ],
        ];

        foreach ($feeds as $data) {
            Feed::updateOrCreate(
                ['link' => $data['link']], // 重複防止
                $data
            );
        }
    }
}