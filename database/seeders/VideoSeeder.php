<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Video;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Apollo 11 - How NASA Landed the First Humans on the Moon',
                'video_path' => 'videos/apollo11.mp4',
                'category' => 'moon',
                'duration' => '02:30',
                'views' => 15200,
            ],
            [
                'title' => 'How Long Is a Day on Every Planet?',
                'video_path' => 'videos/planet-day.mp4',
                'category' => 'planet',
                'duration' => '03:15',
                'views' => 8900,
            ],
            [
                'title' => 'Mengenal Nama-Nama Planet Sambil Bernyanyi',
                'video_path' => 'videos/planet-song.mp4',
                'category' => 'education',
                'duration' => '02:45',
                'views' => 12400,
            ],
        ];

        foreach ($videos as $video) {
            Video::create($video);
        }
    }
}