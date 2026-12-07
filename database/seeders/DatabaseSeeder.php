<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'chamanzi@gmail.com'],
            [
                'name' => 'acer',
                'password' => bcrypt('Tanzania2000'),
                'is_admin' => true,
            ]
        );

        $categories = [
            ['name' => 'Music', 'slug' => 'music'],
            ['name' => 'Gaming', 'slug' => 'gaming'],
            ['name' => 'Education', 'slug' => 'education'],
            ['name' => 'Sports', 'slug' => 'sports'],
            ['name' => 'Entertainment', 'slug' => 'entertainment'],
            ['name' => 'Technology', 'slug' => 'technology'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug']], $cat);
        }

        $titles = [
            'Music' => [
                'Summer Vibes 2024', 'Lo-Fi Beats to Relax', 'Jazz Night Live Session',
                'Classical Piano Masterpieces', 'Electronic Dance Mix', 'Acoustic Guitar Covers',
                'Hip Hop Top Hits', 'Indie Rock Playlist',
            ],
            'Gaming' => [
                'Elden Ring Boss Rush', 'Valorant Clutch Moments', 'Zelda Tears of Kingdom Review',
                'Cyberpunk 2077 Gameplay', 'Fortnite Victory Royale', 'Minecraft Build Challenge',
                'Call of Duty Warzone', 'Among Us Funny Moments',
            ],
            'Education' => [
                'Calculus Made Easy', 'World History Timeline', 'How Engines Work',
                'JavaScript Crash Course', 'Photoshop for Beginners', 'Machine Learning Basics',
                'Learn Spanish in 30 Days', 'Physics Explained Simply',
            ],
            'Sports' => [
                'Soccer Skills Tutorial', 'NBA Top 10 Plays', 'F1 Monaco Grand Prix',
                'Boxing Knockouts Compilation', 'Tennis Grand Slam Finals', 'MMA Highlights',
                'Skateboarding Tricks', 'Marathon Training Tips',
            ],
                'Entertainment' => [
                'Viral TikTok Compilation', 'Stand Up Comedy Special', 'Movie Bloopers 2024',
                'Magic Tricks Revealed', 'Travel Vlog Japan', 'Cooking Masterclass',
                'DIY Home Projects', 'Reaction Video Compilation',
            ],
            'Technology' => [
                'Tesla Cybertruck Review', 'Building a PC from Scratch', 'AI Art Generation',
                'Quantum Computing Explained', 'Best Smartphones 2024', 'VR Headset Comparison',
                'Web Development Trends', 'Cybersecurity Tips',
            ],
        ];

        $catMap = Category::pluck('id', 'name');

        $videoData = [];
        $idx = 0;
        foreach ($titles as $catName => $catTitles) {
            $catId = $catMap[$catName];
            foreach ($catTitles as $title) {
                $idx++;
                $slug = str($title)->slug() . '-' . $idx;
                $videoData[] = [
                    'category_id' => $catId,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => "Check out this amazing video: $title. High quality content you'll love.",
                    'video_url' => 'https://www.w3schools.com/html/mov_bbb.mp4',
                    'thumbnail_url' => "https://picsum.photos/seed/$slug/320/180",
                    'duration' => rand(1, 15) . ':' . str_pad(rand(0, 59), 2, '0', STR_PAD_LEFT),
                    'views' => rand(100, 99999),
                    'created_at' => now()->subDays(rand(0, 60)),
                ];
            }
        }

        foreach ($videoData as $data) {
            Video::create($data);
        }
    }
}
